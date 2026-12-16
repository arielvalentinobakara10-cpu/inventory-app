<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('rack_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->default(0);
            $table->timestamps();
            $table->unique(['item_id', 'rack_id']);
        });

        Schema::create('stock_in_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number')->unique(); // TRM-0232
            $table->date('transaction_date');
            $table->foreignId('supplier_id')->constrained()->restrictOnDelete();
            $table->string('delivery_note_number')->nullable();
            $table->foreignId('user_id')->constrained()->restrictOnDelete(); // Petugas
            $table->timestamps();
        });

        Schema::create('stock_in_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_in_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('rack_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_out_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique(); // TRK-0413
            $table->date('request_date');
            $table->string('department'); // Produksi, Umum, Teknik
            $table->string('purpose'); // Perawatan mesin, dll.
            $table->enum('status', ['Diajukan', 'Disetujui', 'Dikeluarkan', 'Ditolak'])->default('Diajukan');
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_out_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_out_transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('rack_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_rack_id')->nullable()->constrained('racks')->nullOnDelete();
            $table->foreignId('to_rack_id')->nullable()->constrained('racks')->nullOnDelete();
            $table->string('reference_code')->nullable(); // TRM-0205, TRK-0388, OPN-0012, MUT-...
            $table->enum('movement_type', ['Saldo Awal', 'Masuk', 'Keluar', 'Mutasi', 'Opname']);
            $table->integer('qty_in')->default(0);
            $table->integer('qty_out')->default(0);
            $table->integer('balance_after')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('opname_code')->unique(); // OPN-0013
            $table->date('opname_date');
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete(); // Petugas
            $table->enum('status', ['Draft', 'Selesai Hitung', 'Diterapkan'])->default('Draft');
            $table->text('adjustment_reason')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->timestamp('applied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->restrictOnDelete();
            $table->foreignId('rack_id')->constrained()->restrictOnDelete();
            $table->integer('system_stock');
            $table->integer('physical_stock');
            $table->integer('difference'); // physical_stock - system_stock
            $table->string('notes')->nullable(); // Rusak, Salah catat, dll.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_items');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_out_items');
        Schema::dropIfExists('stock_out_transactions');
        Schema::dropIfExists('stock_in_items');
        Schema::dropIfExists('stock_in_transactions');
        Schema::dropIfExists('item_stocks');
    }
};