<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PosController extends Controller
{
    // Halaman Utama POS
    public function index(Request $request)
    {
        // Load all products for client-side filtering with Alpine.js
        $products = Product::latest()->get();
        $categories = Product::distinct()->pluck('category');

        return view('pos.index', compact('products', 'categories'));
    }

    public function adminIndex(Request $request)
    {
        // Load all products for client-side filtering with Alpine.js
        $products = Product::latest()->get();
        $categories = Product::distinct()->pluck('category');

        return view('products.manage', compact('products', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        // Cek jika ada upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return back()->with('success', 'Produk berhasil diperbarui!');
    }

    // 3. Logic Hapus
    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar dari folder agar tidak menumpuk sampah
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }

    // Proses Simpan Transaksi
    public function store(Request $request)
    {
        $request->validate([ /* ... validasi lama ... */]);

        try {
            DB::transaction(function () use ($request) {
                // Buat Order
                $order = Order::create([
                    'invoice_number' => 'INV-' . time(),
                    'customer_name' => $request->customer_name ?? 'Guest',
                    'total_price' => $request->total_amount,
                    'status' => 'paid',
                    'payment_method' => $request->payment_method ?? 'cash',
                    'cash_received' => $request->cash_received ?? $request->total_amount,
                    'change_amount' => $request->change_amount ?? 0,
                ]);

                foreach ($request->cart as $item) {
                    // AMBIL DATA PRODUK ASLI DARI DB
                    $product = Product::lockForUpdate()->find($item['id']);

                    // CEK STOK
                    if (!$product || $product->stock < $item['qty']) {
                        throw new \Exception("Stok " . ($product->name ?? 'Produk') . " habis atau kurang!");
                    }

                    // KURANGI STOK
                    $product->decrement('stock', $item['qty']);

                    // Simpan Item
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['id'],
                        'quantity' => $item['qty'],
                        'price' => $item['price'],
                    ]);
                }
            });

            return response()->json(['message' => 'Transaksi Berhasil!', 'status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            // Simpan gambar ke folder storage/app/public/products
            $path = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category ?? 'coffee',
            'image' => $path
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    // History Transaksi
    public function history(Request $request)
    {
        // Load all orders for client-side filtering with Alpine.js
        $orders = Order::with('items.product')->latest()->get();

        return view('orders.history', compact('orders'));
    }

    // Detail Order untuk API
    public function historyDetail($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        
        // Transform to match expected format in view
        $orderData = $order->toArray();
        $orderData['order_items'] = $orderData['items'];
        unset($orderData['items']);
        
        return response()->json($orderData);
    }

    // Laporan Keuangan
    public function reports(Request $request)
    {
        $now = now();
        
        // Orders today
        $ordersToday = Order::whereDate('created_at', $now->toDateString())->get();
        
        // Orders this week
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();
        $ordersThisWeek = Order::whereBetween('created_at', [$startOfWeek, $endOfWeek])->get();
        
        // Orders this month
        $ordersThisMonth = Order::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->with('items.product')
            ->latest()
            ->get();
        
        // All orders
        $allOrders = Order::all();
        
        // Daily revenue for chart (last 7 days)
        $dailyRevenue = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $revenue = Order::whereDate('created_at', $date->toDateString())->sum('total_price');
            $dailyRevenue[] = [
                'date' => $date->format('d M'),
                'day' => $date->locale('id')->dayName,
                'revenue' => $revenue
            ];
        }
        
        // Monthly revenue (last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Order::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('total_price');
            $monthlyRevenue[] = [
                'month' => $date->locale('id')->monthName . ' ' . $date->year,
                'revenue' => $revenue
            ];
        }
        
        // Top selling products
        $topProducts = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(quantity * price) as total_revenue')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->with('product')
            ->get();
        
        return view('reports.index', compact(
            'ordersToday',
            'ordersThisWeek',
            'ordersThisMonth',
            'allOrders',
            'dailyRevenue',
            'monthlyRevenue',
            'topProducts'
        ));
    }
}
