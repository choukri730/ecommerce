<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    // Tableau de bord de l'administrateur
    public function __invoke()
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'customers' => User::where('is_admin', false)->count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            // Le chiffre d'affaires ne compte pas les commandes annulées
            'revenue' => Order::where('status', '!=', 'cancelled')->sum('total_price'),
        ];

        // Nombre de commandes par statut
        $byStatus = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // 5 produits les plus vendus
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as sold'))
            ->groupBy('product_id')
            ->orderByDesc('sold')
            ->with('product')
            ->take(5)
            ->get();

        // 5 dernières commandes
        $latestOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'byStatus', 'topProducts', 'latestOrders'));
    }
}
