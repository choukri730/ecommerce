<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    // Crée (ou met à jour) le compte administrateur de démonstration
    public function run(): void
    {
        Model::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'admin@zcbeauty.test'],
                [
                    'name' => 'Administrateur',
                    'password' => Hash::make('admin1234'),
                    'is_admin' => true,
                ]
            );
        });
    }
}
