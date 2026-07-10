<?php
// database/seeders/CouponSeeder.php
// Challenge 3: data kupon untuk statistik "Kupon Aktif / Kadaluarsa / Total Penggunaan"

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            ['code' => 'WELCOME10', 'discount_type' => 'percent', 'discount_value' => 10, 'min_order' => 50000, 'expires_at' => now()->addMonths(2), 'usage_limit' => 100, 'used_count' => 42],
            ['code' => 'HEMAT25K', 'discount_type' => 'fixed', 'discount_value' => 25000, 'min_order' => 150000, 'expires_at' => now()->addMonth(), 'usage_limit' => 50, 'used_count' => 12],
            ['code' => 'GRATISONGKIR', 'discount_type' => 'fixed', 'discount_value' => 15000, 'min_order' => 100000, 'expires_at' => now()->addWeeks(3), 'usage_limit' => 0, 'used_count' => 87],
            ['code' => 'FLASHSALE20', 'discount_type' => 'percent', 'discount_value' => 20, 'min_order' => 0, 'expires_at' => now()->addDays(10), 'usage_limit' => 200, 'used_count' => 156],
            ['code' => 'RAMADAN2025', 'discount_type' => 'percent', 'discount_value' => 15, 'min_order' => 75000, 'expires_at' => now()->subMonths(2), 'usage_limit' => 100, 'used_count' => 98],
            ['code' => 'NEWYEAR30', 'discount_type' => 'percent', 'discount_value' => 30, 'min_order' => 100000, 'expires_at' => now()->subMonth(), 'usage_limit' => 80, 'used_count' => 80],
            ['code' => 'GAJIAN50K', 'discount_type' => 'fixed', 'discount_value' => 50000, 'min_order' => 300000, 'expires_at' => now()->subWeeks(5), 'usage_limit' => 40, 'used_count' => 33],
        ];

        foreach ($coupons as $coupon) {
            Coupon::query()->updateOrCreate(['code' => $coupon['code']], $coupon);
        }

        $this->command->info('✅ ' . count($coupons) . ' kupon berhasil dibuat.');
    }
}
