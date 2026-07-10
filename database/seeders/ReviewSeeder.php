<?php
// database/seeders/ReviewSeeder.php
// Challenge 2: buat 300 review dengan distribusi rating realistis

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        if (User::count() === 0 || Product::count() === 0) {
            $this->command->warn('Tidak ada user/produk! Jalankan UserSeeder & ProductSeeder terlebih dahulu.');
            return;
        }

        Review::factory()->count(300)->create();

        $this->command->info('✅ 300 review berhasil dibuat.');
    }
}
