<?php
// database/migrations/2026_07_03_081012_add_stock_to_products_table.php
// menambah kolom rating & review_count, memperbesar kolom name, dan index baru.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tambah kolom setelah "stock"
            $table->decimal('rating', 3, 2)->default(0)->after('stock');
            $table->integer('review_count')->default(0)->after('rating');

            // Ubah kolom yang sudah ada (butuh doctrine/dbal)
            $table->string('name', 300)->change(); // perbesar dari 200 ke 300

            // Tambah index baru
            $table->index('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['products_rating_index']);
            $table->dropColumn(['rating', 'review_count']);
        });
    }
};
