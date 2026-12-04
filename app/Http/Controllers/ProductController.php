<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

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
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    // Valider et enregistrer un produit
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->saveImage($request->file('image'), $validated['name']);
        }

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

    // Afficher un produit
    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }

    // Afficher le formulaire de modification
    public function edit(Product $product)
    {
        $product->load('category');
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    // Enregistrer la modification
    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request);
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $validated['image'] = $this->saveImage($request->file('image'), $validated['name']);
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit modifié avec succès !');
    }

    // Supprimer un produit
    public function destroy(Product $product)
    {
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit supprimé avec succès !');
    }

    // Règles de validation communes (ajout et modification)
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    // Enregistre la photo dans public/images/products et renvoie son nom de fichier
    private function saveImage(UploadedFile $file, string $name): string
    {
        $filename = 'upload-' . Str::slug($name) . '-' . time() . '.' . $file->extension();
        $file->move(public_path('images/products'), $filename);

        return $filename;
    }

    // Supprime une photo téléversée (les photos du catalogue de départ ne sont jamais supprimées)
    private function deleteImage(?string $filename): void
    {
        if ($filename && str_starts_with($filename, 'upload-')) {
            $path = public_path('images/products/' . $filename);

            if (file_exists($path)) {
                unlink($path);
            }
        }
    }
}
