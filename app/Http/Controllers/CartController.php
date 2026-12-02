<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Récupérer le panier de l'utilisateur (le premier user, sans authentification)
    private function currentCart(): Cart
    {
        $user = User::firstOrFail();

        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    // Afficher le panier
    public function index()
    {
        $cart = $this->currentCart();
        $items = $cart->items()->with('product')->get();
        $total = $cart->getTotalPrice();

        return view('cart.index', compact('items', 'total'));
    }

    // Ajouter un produit (ou incrémenter la quantité)
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $cart = $this->currentCart();

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->quantity += $validated['quantity'];
            $item->save();
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produit ajouté au panier !');
    }

    // Modifier la quantité d'une ligne
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = $this->currentCart()->items()->findOrFail($id);
        $item->update(['quantity' => $validated['quantity']]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Quantité mise à jour.');
    }

    // Supprimer une ligne du panier
    public function remove($id)
    {
        $item = $this->currentCart()->items()->findOrFail($id);
        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produit retiré du panier.');
    }

    // Vider le panier
    public function clear()
    {
        $this->currentCart()->items()->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Panier vidé.');
    }
}