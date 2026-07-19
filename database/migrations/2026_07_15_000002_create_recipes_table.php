<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->nullable(); // appetizer, main, dessert, beverage
            $table->decimal('selling_price', 12, 2)->default(0); // harga jual
            $table->decimal('target_fc', 5, 2)->default(30); // target food cost %
            $table->decimal('total_cost', 12, 2)->default(0); // auto calc
            $table->decimal('food_cost_percent', 5, 2)->default(0); // auto: cost / selling_price
            $table->decimal('proposed_price', 12, 2)->default(0); // auto: cost / (target_fc/100)
            $table->decimal('margin_percent', 5, 2)->default(0); // auto calc
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'name']);
        });

        Schema::create('recipe_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->decimal('qty_grams', 10, 2)->default(0); // gram or ml
            $table->decimal('cost', 12, 2)->default(0); // qty_grams * ingredient.price_per_gram
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_items');
        Schema::dropIfExists('recipes');
    }
};
