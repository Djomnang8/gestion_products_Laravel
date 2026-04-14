<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\JournalService; // Importation du service de log
use Illuminate\Http\Request;

class SupplierController extends Controller
{
     public function index()
{
    $suppliers = Supplier::all();
    return view('suppliers.index', compact('suppliers'));
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:suppliers',
            'phone' => 'required',
            'address' => 'nullable'
        ]);

        $supplier = Supplier::create($data);

        // Action enregistrée dans le journal
        JournalService::log("Création du fournisseur : " . $supplier->name, $supplier);

        return redirect()->back()->with('success', 'Fournisseur ajouté avec succès');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $supplier->id,
            'phone' => 'required',
        ]);

        $supplier->update($data);

        // Action enregistrée dans le journal
        JournalService::log("Modification du fournisseur ID: " . $supplier->id);

        return redirect()->back()->with('success', 'Mise à jour effectuée');
    }



public function create()
{
    return view('suppliers.create');
}

public function edit(Supplier $supplier)
{
    return view('suppliers.edit', compact('supplier'));
}

    public function destroy(Supplier $supplier)
    {
        $name = $supplier->name;
        $supplier->delete();

        // Action enregistrée dans le journal
        JournalService::log("Suppression du fournisseur : " . $name);

        return redirect()->back()->with('success', 'Fournisseur supprimé');
    }
}
