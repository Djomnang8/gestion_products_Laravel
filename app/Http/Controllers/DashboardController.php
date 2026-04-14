<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = [];

        if ($user->hasRole('vendeur')) {
            $data['totalProducts'] = Product::count();
            $data['pendingOrders'] = Order::where('status', 'en_attente')->get();
        }

        if ($user->hasRole('client')) {
            $data['products'] = Product::where('stock', '>', 0)->get();
        }

        return view('dashboard', $data);
    }
}
