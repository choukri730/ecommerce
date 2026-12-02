<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class, // D'abord les catégories
            ProductSeeder::class,  // Ensuite les produits
        ]);
    }
}