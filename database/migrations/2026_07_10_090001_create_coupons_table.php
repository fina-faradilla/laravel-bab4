<?php
// database/migrations/2026_07_10_090001_create_coupons_table.php
// Challenge 1: Database Schema Toko - tabel coupons

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('discount_type', ['percent', 'fixed']);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('min_order', 12, 2)->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->unsignedInteger('usage_limit')->default(0); // 0 = tak terbatas
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamps();

            // Index untuk kolom yang sering dipakai di WHERE (cek status aktif/kadaluarsa)
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
