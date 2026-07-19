<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('unit')->default('kg'); // kg, liter, gram, ml, butir
            $table->decimal('base_price', 12, 2)->default(0); // harga dasar per unit
            $table->decimal('loss_percent', 5, 2)->default(0); // cost loss %
            $table->decimal('yield_percent', 5, 2)->default(100); // 100 - loss%
            $table->decimal('price_after_loss', 12, 2)->default(0); // base_price / yield%
            $table->decimal('price_per_gram', 12, 2)->default(0); // price_after_loss / (1kg/liter in gram)
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
