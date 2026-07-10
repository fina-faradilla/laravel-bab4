<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: seeder yang punya FK harus dipanggil setelah parent-nya
        $this->call([
            AdminUserSeeder::class,     // 1. Admin user
            UserSeeder::class,          // 1. User biasa
            CategorySeeder::class,      // 2. Kategori (harus sebelum produk)
            ProductSeeder::class,       // 3. Produk (butuh kategori)
            UpdateProductSeeder::class, // 4. Update rating & review_count produk
            OrderSeeder::class,         // 5. Order + order items (butuh user & produk)
            ReviewSeeder::class,        // 6. Review (butuh user & produk)
            CouponSeeder::class,        // 7. Kupon (independen)
        ]);
    }
}
