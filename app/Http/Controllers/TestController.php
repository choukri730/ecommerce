<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class TestController extends Controller
{
    // 1. Tous les produits
    public function products()
    {
        return Product::all();
    }

    // 2. Un produit à partir de son identifiant
    public function product($id)
    {
        return Product::findOrFail($id);
    }

    // 3. La catégorie d'un produit
    public function productCategory($id)
    {
        return Product::findOrFail($id)->category;
    }

    // 4. Tous les produits d'une catégorie
    public function categoryProducts($id)
    {
        return Category::findOrFail($id)->products;
    }

    // 5. Le panier d'un utilisateur
    public function userCart($id)
    {
        return User::findOrFail($id)->cart;
    }

    // 6. Les articles (lignes) d'un panier, avec leur produit
    public function cartItems($id)
    {
        return Cart::findOrFail($id)->items()->with('product')->get();
    }

    // 7. Les commandes d'un utilisateur
    public function userOrders($id)
    {
        return User::findOrFail($id)->orders;
    }

    // Partie 4 : total du panier
    public function cartTotal($id)
    {
        $cart = Cart::findOrFail($id);

        return response()->json([
            'cart_id' => $cart->id,
            'total'   => $cart->getTotalPrice(),
        ]);
    }
}