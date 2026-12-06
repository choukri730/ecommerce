<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private function currentCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => auth()->id()]);
    }

    // Page "Valider la commande" (adresse de livraison + récapitulatif)
    public function checkout()
    {
        $cart = $this->currentCart();
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Votre panier est vide.']);
        }

        $total = $cart->getTotalPrice();

        return view('orders.checkout', compact('items', 'total'));
    }

    // Enregistrer la commande à partir du panier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
        ]);

        $cart = $this->currentCart();
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Votre panier est vide.']);
        }

        $order = DB::transaction(function () use ($validated, $cart, $items) {
            $order = Order::create($validated + [
                'user_id' => auth()->id(),
                'total_price' => $cart->getTotalPrice(),
                'status' => 'pending',
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                ]);
            }

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Commande validée. Merci pour votre achat !');
    }

    // Mes commandes (client connecté)
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->withCount('items')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Détail d'une commande (propriétaire ou administrateur)
    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id() || auth()->user()->is_admin, 403);

        $order->load('items.product', 'user');

        return view('orders.show', compact('order'));
    }

    // Administration : toutes les commandes
    public function adminIndex()
    {
        $orders = Order::with('user')
            ->withCount('items')
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    // Administration : changer le statut d'une commande
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update($validated);

        return back()->with('success', 'Statut de la commande mis à jour.');
    }
}
