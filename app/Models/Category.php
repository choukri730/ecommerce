<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // 👇 AJOUTE CETTE MÉTHODE ICI 👇
    public function products()
    {
        // Une catégorie possède plusieurs produits
        return $this->hasMany(Product::class);
    }
}