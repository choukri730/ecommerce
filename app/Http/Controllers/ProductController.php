<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Afficher la liste des produits
    public function index()
    {
        $products = Product::with('category')->get();

        return view('products.index', compact('products'));
    }

    // Afficher le formulaire d'ajout (avec la liste des catégories)
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    // Valider et enregistrer un produit
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit ajouté avec succès !');
    }

    // Afficher les produits d'une catégorie
    public function byCategory(Category $category)
    {
        $products = $category->products;

        return view('products.by-category', compact('category', 'products'));
    }

        /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // On charge la catégorie liée pour l'afficher dans la vue
        $product->load('category'); 
        
        return view('products.show', compact('product'));
    }

        // Afficher le formulaire de modification
    public function edit(Product $product)
    {
        // On charge la catégorie (optionnel, mais utile si tu as une liste déroulante)
        $product->load('category'); 
        
        return view('products.edit', compact('product'));
    }

    // Enregistrer la modification
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
                         ->with('success', 'Produit modifié avec succès !');
    }

        /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // On supprime le produit
        $product->delete();

        // On redirige vers la liste avec un message de succès
        return redirect()->route('products.index')
                         ->with('success', 'Produit supprimé avec succès !');
    }
}