<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Coordonnées de livraison
        if (! Schema::hasColumn('orders', 'full_name')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('full_name')->nullable()->after('user_id');
                $table->string('phone', 30)->nullable()->after('full_name');
                $table->string('city', 100)->nullable()->after('phone');
                $table->text('address')->nullable()->after('city');
            });
        }

        // Le statut devient un simple texte (pending, processing, shipped, delivered, cancelled)
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'phone', 'city', 'address']);
        });
    }
};
