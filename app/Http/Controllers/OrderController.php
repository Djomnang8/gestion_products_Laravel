<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\JournalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     // Liste des commandes (Admin voit tout, Client voit les siennes)
    public function index()
    {
        if (Auth::user()->hasRole('admin')) {
            $orders = Order::with('user')->latest()->get();
        } else {
            $orders = Order::where('user_id', Auth::id())->latest()->get();
        }
        return view('orders.index', compact('orders'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // Enregistrement d'une commande
    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity'   => 'required|integer|min:1',
    ]);

    $product = Product::findOrFail($request->product_id);

    if ($product->stock < $request->quantity) {
        return back()->with('error', 'Stock insuffisant !');
    }

    $total = $product->price * $request->quantity;

    $order = Order::create([
        'user_id'      => Auth::id(),
        'product_id'   => $request->product_id,   // ← Ajouté
        'quantity'     => $request->quantity,     // ← Ajouté
        'total_amount' => $total,
        'status'       => 'en_attente'
    ]);

    JournalService::log(
        "Commande passée par le client : " . Auth::user()->name,
        $order,
        ['montant' => $total, 'produit' => $product->name]
    );

    return redirect()->route('orders.index')->with('success', 'Commande enregistrée.');
}


    public function acceptOrder(Order $order)
{
    // 1. Vérifier si le stock est suffisant
    if ($order->product->stock < $order->quantity) {
        return back()->with('error', 'Stock insuffisant pour valider cette commande.');
    }

    // 2. Accepter la commande
    $order->update(['status' => 'accepte']);

    // 3. DIMINUTION AUTOMATIQUE DU STOCK
    $order->product->decrement('stock', $order->quantity);

    // 4. Notification (Via session pour le dashboard vendeur)
    return back()->with('notification', 'Nouvelle commande acceptée. Stock mis à jour.');
}

public function validateOrder(Order $order)
{
    // 1. Mettre à jour la commande
    $order->update([
        'status' => 'payé',
        'vendor_id' => auth()->id() // On enregistre qui a validé
    ]);

    // 2. Journaliser l'action (Base de données)
    \App\Services\JournalService::log(
        "Commande ID {$order->id} validée par " . auth()->user()->name,
        $order
    );

    // 3. Mettre à jour le fichier .txt du client
    \App\Services\ReportService::updateClientReport($order->user);

    return redirect()->back()->with('success', 'Commande validée et rapport client mis à jour.');
}

public function rejectOrder(Order $order)
{
    if ($order->status != 'en_attente') {
        return back()->with('error', 'Cette commande ne peut plus être rejetée.');
    }

    $order->update(['status' => 'rejete']);

    JournalService::log(
        "Commande #{$order->id} rejetée par " . auth()->user()->name,
        $order
    );

    // Notification pour le client (stockée en session)
    session()->flash('notification_client_' . $order->user_id, "Votre commande #{$order->id} a été rejetée.");

    return back()->with('success', 'Commande rejetée.');
}
    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
