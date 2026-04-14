<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Order;
use App\Services\JournalService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Liste des produits.
     */
    public function index()
    {
        $products = Product::with(['category', 'supplier'])->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Enregistrement d'un nouveau produit.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:products,name',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'supplier_id' => 'nullable|exists:suppliers,id',
    ]);

    $product = Product::create($request->all());

    JournalService::log("Produit créé : {$product->name}", $product);

    return redirect()->route('products.index')
                     ->with('success', 'Produit ajouté avec succès.');
}

     /**
     * Mise à jour d'un produit.
     */
public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:products,name,' . $product->id,
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'supplier_id' => 'nullable|exists:suppliers,id',
    ]);

    $product->update($request->all());

    JournalService::log("Produit modifié : {$product->name}", $product);

    return redirect()->route('products.index')
                     ->with('success', 'Produit mis à jour.');
}

    /**
     * Affichage d'un produit (optionnel).
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Formulaire d'édition.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }


    /**
     * Suppression d'un produit.
     */
    public function destroy(Product $product)
    {
        $name = $product->name;
        $product->delete();

        JournalService::log("Produit supprimé : {$name}");

        return redirect()->route('products.index')
                         ->with('success', 'Produit supprimé.');
    }

    /**
     * Dashboard vendeur (statistiques et commandes en attente).
     */
    public function vendorDashboard()
    {
        $totalProducts = Product::count();
        $pendingOrders = Order::where('status', 'en_attente')->get();

        return view('vendeur.dashboard', compact('totalProducts', 'pendingOrders'));
    }

    /**
     * Inventaire : produits entrants/sortants par mois/année.
     */
    public function inventory(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));

        $outgoing = Order::where('status', 'accepte')
                         ->whereMonth('created_at', $month)
                         ->whereYear('created_at', $year)
                         ->with('product')
                         ->get();

        return view('vendeur.inventory', compact('outgoing', 'month', 'year'));
    }
}
