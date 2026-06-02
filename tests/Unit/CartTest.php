<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Category;

class CartTest extends TestCase
{
    public function test_cart_total_calculation()
    {
        $category = Category::create([
            'name' => 'Кроссовки',
            'slug' => 'sneakers'
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test' . time() . '@test.com', 
            'password' => bcrypt('password'),
            'role_id' => 1
        ]);

        $product1 = Product::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Товар 1',
            'price' => 1000,
            'description' => 'Описание товара 1',
            'condition' => 'Отличное',
            'status' => 'approved'
        ]);
        
        $product2 = Product::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'Товар 2',
            'price' => 500,
            'description' => 'Описание товара 2',
            'condition' => 'Отличное',
            'status' => 'approved'
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product1->id,
            'quantity' => 2
        ]);
        
        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product2->id,
            'quantity' => 1
        ]);

        $total = Cart::where('user_id', $user->id)
            ->with('product')
            ->get()
            ->sum(fn($item) => $item->product->price * $item->quantity);

        $this->assertEquals(2500, $total);

        Cart::where('user_id', $user->id)->delete();
        $product1->delete();
        $product2->delete();
        $category->delete();
        $user->delete();
    }

    public function test_cart_item_deletion()
{

    $category = Category::create([
        'name' => 'Кроссовки',
        'slug' => 'sneakers'
    ]);

    $user = User::create([
        'name' => 'Test User 2',
        'email' => 'test2' . time() . '@test.com',
        'password' => bcrypt('password'),
        'role_id' => 1
    ]);

    $product = Product::create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'name' => 'Тестовый товар',
        'price' => 1000,
        'description' => 'Описание',
        'condition' => 'Отличное',
        'status' => 'approved'
    ]);

    $cart = Cart::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1
    ]);

    $cart->delete();

    $this->assertDatabaseMissing('carts', ['id' => $cart->id]);

    $product->delete();
    $category->delete();
    $user->delete();
}
}