<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('admin'); // admin, cashier
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable()->default('utensils');
            $table->string('color')->nullable()->default('amber');
            $table->timestamps();
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('category')->default('Bahan Baku'); // Bahan Baku, Kemasan, Perlengkapan
            $table->string('unit')->default('gram'); // gram, ml, pcs, porsi, lembar
            $table->decimal('stock', 12, 2)->default(0);
            $table->decimal('min_stock', 12, 2)->default(10);
            $table->decimal('cost_per_unit', 12, 2)->default(0); // Harga modal per 1 satuan
            $table->string('supplier')->nullable();
            $table->timestamps();
        });

        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('sku')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image_url')->nullable();
            $table->decimal('price', 12, 2)->default(0); // Harga jual
            $table->decimal('cost_price', 12, 2)->default(0); // Harga modal (HPP) per porsi
            $table->boolean('auto_calc_cost')->default(false); // Hitung modal otomatis dari resep
            $table->integer('stock')->default(0); // Stok porsi menu tersedia
            $table->integer('min_stock')->default(5);
            $table->boolean('track_stock')->default(true); // Kurangi stok menu saat terjual
            $table->boolean('auto_deduct_ingredients')->default(true); // Kurangi stok bahan sesuai resep saat terjual
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_ingredients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $table->decimal('quantity_used', 12, 2)->default(1); // Jumlah bahan per 1 porsi menu
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->string('customer_name')->default('Pelanggan Umum');
            $table->string('order_type')->default('Dine In'); // Dine In, Take Away, Delivery
            $table->string('table_number')->nullable();
            $table->string('payment_method')->default('Tunai'); // Tunai, QRIS, Debit/Transfer
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('discount_amount', 14, 2)->default(0);
            $table->decimal('tax_amount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0); // Total pendapatan bersih
            $table->decimal('total_cost', 14, 2)->default(0); // Total HPP / modal transaksi
            $table->decimal('gross_profit', 14, 2)->default(0); // Laba kotor (total_amount - tax_amount - total_cost)
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('change_amount', 14, 2)->default(0);
            $table->string('status')->default('completed'); // completed, cancelled
            $table->text('notes')->nullable();
            $table->string('cashier_name')->default('Kasir Utama');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained('menus')->nullOnDelete();
            $table->string('menu_name');
            $table->string('menu_sku')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('unit_cost', 12, 2)->default(0); // Snapshot harga modal saat transaksi
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->decimal('profit', 14, 2)->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('reference_type'); // menu, ingredient
            $table->unsignedBigInteger('reference_id');
            $table->string('item_name');
            $table->string('type'); // in, out, adjustment, sale
            $table->decimal('quantity', 12, 2);
            $table->decimal('before_stock', 12, 2)->default(0);
            $table->decimal('after_stock', 12, 2)->default(0);
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date');
            $table->string('title');
            $table->string('category')->default('Operasional'); // Operasional, Belanja Bahan, Gaji, Lainnya
            $table->decimal('amount', 14, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('menu_ingredients');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('users');
    }
};
