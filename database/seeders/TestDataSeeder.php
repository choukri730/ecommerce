<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Client Test',
            'email' => 'client@test.com',
        ]);

        $electro = Category::create(['name' => 'Électronique', 'description' => 'Appareils électroniques']);
        $livres  = Category::create(['name' => 'Livres', 'description' => 'Livres et manuels']);

        $laptop = Product::create([
            'category_id' => $electro->id, 'name' => 'Ordinateur portable',
            'description' => 'PC 15 pouces', 'price' => 5500.00, 'stock' => 10,
        ]);
        $souris = Product::create([
            'category_id' => $electro->id, 'name' => 'Souris sans fil',
            'description' => 'Souris optique', 'price' => 120.00, 'stock' => 50,
        ]);
        $livre = Product::create([
            'category_id' => $livres->id, 'name' => 'Livre Laravel',
            'description' => 'Guide Laravel', 'price' => 250.00, 'stock' => 30,
        ]);

        $cart = Cart::create(['user_id' => $user->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $laptop->id, 'quantity' => 1]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $souris->id, 'quantity' => 2]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $livre->id,  'quantity' => 3]);

        $order = Order::create([
            'user_id' => $user->id, 'total_price' => 370.00, 'status' => 'paid',
        ]);
        OrderItem::create([
            'order_id' => $order->id, 'product_id' => $souris->id,
            'quantity' => 1, 'unit_price' => $souris->price,
        ]);
        OrderItem::create([
            'order_id' => $order->id, 'product_id' => $livre->id,
            'quantity' => 1, 'unit_price' => $livre->price,
        ]);
    }
}