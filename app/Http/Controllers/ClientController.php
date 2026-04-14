<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
        // Voir les produits disponibles
        $products = Product::where('stock', '>', 0)->get();
        return view('client.dashboard', compact('products'));
    }

    public function myOrders()
    {
        // Historique des commandes du client connecté
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('client.orders', compact('orders'));
    }
}
