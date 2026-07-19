<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Karyawan
        Schema::create('hpp_employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('position')->nullable();
            $table->decimal('salary', 12, 2)->default(0);
            $table->timestamps();
        });

        // Kategori Overhead
        Schema::create('hpp_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('type')->default('overhead'); // overhead, license, etc
            $table->timestamps();
        });

        // Transaksi HPP per bulan
        Schema::create('hpp_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('category_type'); // raw_material, labor, overhead
            $table->foreignId('hpp_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('hpp_employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->decimal('amount', 12, 2)->default(0);
            $table->year('year');
            $table->tinyInteger('month');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['year', 'month']);
        });

        // Periode laporan HPP
        Schema::create('hpp_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->year('year');
            $table->tinyInteger('month');
            $table->decimal('total_raw_material', 12, 2)->default(0);
            $table->decimal('total_labor', 12, 2)->default(0);
            $table->decimal('total_overhead', 12, 2)->default(0);
            $table->decimal('total_hpp', 12, 2)->default(0);
            $table->integer('total_menus_sold')->default(0); // jumlah menu terjual
            $table->decimal('hpp_per_menu', 12, 2)->default(0); // total_hpp / total_menus_sold
            $table->timestamps();

            $table->unique(['user_id', 'year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hpp_reports');
        Schema::dropIfExists('hpp_transactions');
        Schema::dropIfExists('hpp_categories');
        Schema::dropIfExists('hpp_employees');
    }
};
