<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;

class TestProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Находим продавца (bob3)
        $seller = User::where('email', 'bob3@mail.ru')->first();
        
        if (!$seller) {
            $seller = User::first();
        }
        
        // Получаем ID категорий
        $categories = Category::pluck('id', 'name')->toArray();
        
        $products = [
            // Кроссовки
            [
                'name' => 'Nike Air Jordan 1 Retro High Chicago',
                'brand' => 'Nike Jordan',
                'size' => '43',
                'price' => 45990,
                'description' => 'Легендарные Air Jordan 1 в оригинальной расцветке Chicago. Полный комплект, коробка в идеальном состоянии.',
                'category' => 'Кроссовки',
            ],
            [
                'name' => 'Adidas Yeezy Boost 350 V2 Zebra',
                'brand' => 'Adidas Yeezy',
                'size' => '42.5',
                'price' => 38990,
                'description' => 'Yeezy 350 V2 в лимитированной расцветке Zebra. Редкая модель, состояние отличное.',
                'category' => 'Кроссовки',
            ],
            [
                'name' => 'New Balance 990v3 Made in USA',
                'brand' => 'New Balance',
                'size' => '44',
                'price' => 18990,
                'description' => 'Классические New Balance 990v3, произведённые в США. Отличное состояние.',
                'category' => 'Кроссовки',
            ],
            [
                'name' => 'Asics Gel-Kayano 14 Cream',
                'brand' => 'Asics',
                'size' => '42',
                'price' => 15990,
                'description' => 'Asics Gel-Kayano 14 в кремовом цвете. Трендовая модель 2024 года.',
                'category' => 'Кроссовки',
            ],
            
            // Худи и толстовки
            [
                'name' => 'Supreme Box Logo Hoodie Black',
                'brand' => 'Supreme',
                'size' => 'L',
                'price' => 35000,
                'description' => 'Оригинальный худи Supreme Box Logo. Цвет черный, состояние отличное.',
                'category' => 'Худи',
            ],
            [
                'name' => 'Essentials Fear of God Hoodie Cream',
                'brand' => 'Fear of God Essentials',
                'size' => 'M',
                'price' => 12500,
                'description' => 'Оверсайз худи Essentials в кремовом цвете. Очень популярная модель.',
                'category' => 'Худи',
            ],
            [
                'name' => 'Palace Tri-Ferg Hoodie White',
                'brand' => 'Palace',
                'size' => 'XL',
                'price' => 18990,
                'description' => 'Оригинальный худи Palace с логотипом Tri-Ferg. Редкий экземпляр.',
                'category' => 'Худи',
            ],
            
            // Куртки
            [
                'name' => 'The North Face Nuptse 1996 Retro',
                'brand' => 'The North Face',
                'size' => 'L',
                'price' => 28990,
                'description' => 'Культовая пуховая куртка Nuptse 1996 Retro. Чёрный цвет.',
                'category' => 'Куртки',
            ],
            [
                'name' => 'Carhartt WIP Detroit Jacket Brown',
                'brand' => 'Carhartt WIP',
                'size' => 'XL',
                'price' => 12990,
                'description' => 'Оригинальная куртка Carhartt Detroit. Коричневый цвет, отличное состояние.',
                'category' => 'Куртки',
            ],
            [
                'name' => 'Stüssy 8-Ball Jacket Black',
                'brand' => 'Stüssy',
                'size' => 'M',
                'price' => 18990,
                'description' => 'Куртка Stüssy с легендарным принтом 8-Ball. Винтажная вещь.',
                'category' => 'Куртки',
            ],
            
            // Футболки
            [
                'name' => 'Vintage Nirvana Nevermind Tee',
                'brand' => 'Nirvana',
                'size' => 'M',
                'price' => 5500,
                'description' => 'Винтажная футболка Nirvana Nevermind. Оригинал 90-х годов.',
                'category' => 'Футболки',
            ],
            [
                'name' => 'Kanye West The Life of Pablo Tee',
                'brand' => 'Kanye West',
                'size' => 'L',
                'price' => 12000,
                'description' => 'Лицензионная футболка с тура The Life of Pablo. Коллекционный экземпляр.',
                'category' => 'Футболки',
            ],
        ];
        
        $added = 0;
        foreach ($products as $productData) {
            $categoryId = $categories[$productData['category']] ?? null;
            
            if (!$categoryId) {
                $this->command->error("Категория '{$productData['category']}' не найдена");
                continue;
            }
            
            Product::create([
                'user_id' => $seller->id,
                'category_id' => $categoryId,
                'name' => $productData['name'],
                'brand' => $productData['brand'],
                'size' => $productData['size'],
                'description' => $productData['description'],
                'condition' => 'Отличное',
                'price' => $productData['price'],
                'status' => 'approved',
                'views' => rand(10, 500),
            ]);
            
            $added++;
        }
        
        $this->command->info("✅ Добавлено $added тестовых товаров!");
        $this->command->info("📊 Всего товаров в каталоге: " . Product::count());
    }
}