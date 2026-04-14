<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Services\JournalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $categories = Category::all();
    return view('categories.index', compact('categories'));
}

    /**
     * Store a newly created resource in storage.
     */
    // Dans Store ou Update, on appelle le journal
public function store(Request $request)
{
    $request->validate(['name' => 'required|unique:categories,name']);
    $category = Category::create($request->all());
    JournalService::log("Création de la catégorie : " . $category->name, $category);
    return redirect()->route('categories.index')->with('success', 'Catégorie ajoutée');
}

public function update(Request $request, Category $category)
{
    $request->validate(['name' => 'required|unique:categories,name,' . $category->id]);
    $category->update($request->all());
    JournalService::log("Modification catégorie : " . $category->name, $category);
    return redirect()->route('categories.index')->with('success', 'Catégorie modifiée.');
}

   public function create()
{
    return view('categories.create');
}

public function edit(Category $category)
{
    return view('categories.edit', compact('category'));
}



public function destroy(Category $category)
{
    $name = $category->name;
    $category->delete();
    JournalService::log("Suppression catégorie : " . $name);
    return redirect()->route('categories.index')->with('success', 'Catégorie supprimée.');
}

}
