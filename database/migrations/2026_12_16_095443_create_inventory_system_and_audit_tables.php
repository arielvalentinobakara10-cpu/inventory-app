<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // minimum_stock, transaction
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('notify_min_stock')->default(true);
            $table->boolean('notify_new_stock_in')->default(true);
            $table->boolean('notify_stock_out_request')->default(true);
            $table->boolean('notify_opname_result')->default(true);
            $table->boolean('notify_email')->default(false);
            $table->string('recipients')->nullable(); // Semua Manajer & Admin
            $table->unsignedInteger('default_min_stock')->default(10);
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('organization_name')->nullable();
            $table->text('address')->nullable();
            $table->string('contact_info')->nullable();
            $table->string('website_or_logo')->nullable();
            $table->string('item_code_format')->default('BRG-0000');
            $table->unsignedInteger('default_minimum_stock')->default(10);
            $table->string('timezone')->default('WIB');
            $table->string('date_format')->default('DD/MM/YYYY');
            $table->unsignedInteger('session_timeout_minutes')->default(15);
            $table->string('backup_schedule')->default('Harian 23:00');
            $table->timestamps();
        });

        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            $table->string('file_path');
            $table->string('file_size_label'); // mis. 24 MB
            $table->timestamp('backed_up_at');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('username_snapshot')->nullable();
            $table->string('module'); // Barang Masuk, Master Barang, Supplier, Login, dll.
            $table->string('action'); // Tambah, Ubah, Hapus, Gagal, Login, Logout
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->json('before_data')->nullable();
            $table->json('after_data')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('backups');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('notification_settings');
        Schema::dropIfExists('notifications');
    }
};