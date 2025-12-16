<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // ☕ ESPRESSO BASED
            ['name' => 'Espresso', 'price' => 15000, 'category' => 'coffee', 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400'],
            ['name' => 'Double Espresso', 'price' => 20000, 'category' => 'coffee', 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400'],
            ['name' => 'Americano', 'price' => 18000, 'category' => 'coffee', 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1551030173-122aabc4489c?w=400'],
            ['name' => 'Long Black', 'price' => 18000, 'category' => 'coffee', 'stock' => 80, 'image' => 'https://images.unsplash.com/photo-1497636577773-f1231844b336?w=400'],
            
            // ☕ MILK COFFEE
            ['name' => 'Cappuccino', 'price' => 25000, 'category' => 'coffee', 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400'],
            ['name' => 'Caffe Latte', 'price' => 25000, 'category' => 'coffee', 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1561882468-9110e03e0f78?w=400'],
            ['name' => 'Flat White', 'price' => 27000, 'category' => 'coffee', 'stock' => 80, 'image' => 'https://images.unsplash.com/photo-1577968897966-3d4325b36b61?w=400'],
            ['name' => 'Macchiato', 'price' => 22000, 'category' => 'coffee', 'stock' => 80, 'image' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400'],
            ['name' => 'Piccolo Latte', 'price' => 20000, 'category' => 'coffee', 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400'],
            
            // ☕ SIGNATURE COFFEE
            ['name' => 'Kopi Susu Gula Aren', 'price' => 22000, 'category' => 'coffee', 'stock' => 150, 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400'],
            ['name' => 'Es Kopi Susu', 'price' => 20000, 'category' => 'coffee', 'stock' => 150, 'image' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=400'],
            ['name' => 'Vietnam Drip', 'price' => 25000, 'category' => 'coffee', 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400'],
            ['name' => 'Affogato', 'price' => 28000, 'category' => 'coffee', 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1579992357154-faf4bde95b3d?w=400'],
            ['name' => 'Mocha', 'price' => 28000, 'category' => 'coffee', 'stock' => 80, 'image' => 'https://images.unsplash.com/photo-1578314675249-a6910f80cc4e?w=400'],
            ['name' => 'Caramel Macchiato', 'price' => 30000, 'category' => 'coffee', 'stock' => 80, 'image' => 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400'],
            ['name' => 'Hazelnut Latte', 'price' => 30000, 'category' => 'coffee', 'stock' => 70, 'image' => 'https://images.unsplash.com/photo-1534778101976-62847782c213?w=400'],
            ['name' => 'Vanilla Latte', 'price' => 28000, 'category' => 'coffee', 'stock' => 70, 'image' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400'],
            
            // ☕ MANUAL BREW
            ['name' => 'V60 Single Origin', 'price' => 35000, 'category' => 'coffee', 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400'],
            ['name' => 'Chemex', 'price' => 40000, 'category' => 'coffee', 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1510591509098-f4fdc6d0ff04?w=400'],
            ['name' => 'French Press', 'price' => 32000, 'category' => 'coffee', 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=400'],
            ['name' => 'Cold Brew', 'price' => 28000, 'category' => 'coffee', 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=400'],
            ['name' => 'Nitro Cold Brew', 'price' => 35000, 'category' => 'coffee', 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?w=400'],
            
            // 🥤 NON-COFFEE
            ['name' => 'Matcha Latte', 'price' => 28000, 'category' => 'non-coffee', 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400'],
            ['name' => 'Taro Latte', 'price' => 26000, 'category' => 'non-coffee', 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1638176066666-ffb2f013c7dd?w=400'],
            ['name' => 'Chocolate', 'price' => 25000, 'category' => 'non-coffee', 'stock' => 80, 'image' => 'https://images.unsplash.com/photo-1542990253-0d0f5be5f0ed?w=400'],
            ['name' => 'Red Velvet', 'price' => 28000, 'category' => 'non-coffee', 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400'],
            
            // 🍞 FOOD
            ['name' => 'Croissant', 'price' => 25000, 'category' => 'food', 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400'],
            ['name' => 'Roti Bakar', 'price' => 18000, 'category' => 'food', 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1619535860434-cf1b93e66e76?w=400'],
            ['name' => 'Banana Bread', 'price' => 22000, 'category' => 'food', 'stock' => 25, 'image' => 'https://images.unsplash.com/photo-1605286742320-7e98e5e07750?w=400'],
            ['name' => 'Sandwich', 'price' => 30000, 'category' => 'food', 'stock' => 20, 'image' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=400'],
            
            // 🍪 SNACK
            ['name' => 'Cookies', 'price' => 15000, 'category' => 'snack', 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400'],
            ['name' => 'Brownies', 'price' => 20000, 'category' => 'snack', 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400'],
            ['name' => 'Kentang Goreng', 'price' => 18000, 'category' => 'snack', 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?w=400'],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
