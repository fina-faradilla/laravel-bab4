<?php
// database/factories/ReviewFactory.php
// Challenge 2: Factory & Seeder 
// Distribusi rating: 40% bintang 5, 30% bintang 4, 20% bintang 3, 10% bintang 1-2

namespace Database\Factories;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    protected static array $positiveComments = [
        'Produk sangat bagus, sesuai deskripsi!',
        'Pengiriman cepat dan kualitas oke.',
        'Sangat puas, akan beli lagi.',
        'Kualitas premium, worth it!',
    ];

    protected static array $neutralComments = [
        'Produk standar, sesuai harga.',
        'Cukup baik, ada beberapa kekurangan kecil.',
        'Lumayan, tidak istimewa tapi tidak buruk.',
    ];

    protected static array $negativeComments = [
        'Kurang sesuai ekspektasi.',
        'Kualitas di bawah standar.',
        'Pengiriman lama dan barang kurang memuaskan.',
    ];

    public function definition(): array
    {
        // Distribusi realistis: 40% (5), 30% (4), 20% (3), 10% (1-2)
        $roll = $this->faker->numberBetween(1, 100);

        $rating = match (true) {
            $roll <= 40 => 5,
            $roll <= 70 => 4,
            $roll <= 90 => 3,
            default => $this->faker->numberBetween(1, 2),
        };

        $comment = match (true) {
            $rating >= 4 => $this->faker->randomElement(self::$positiveComments),
            $rating === 3 => $this->faker->randomElement(self::$neutralComments),
            default => $this->faker->randomElement(self::$negativeComments),
        };

        return [
            'user_id' => User::query()->inRandomOrder()->value('id'),
            'product_id' => Product::query()->inRandomOrder()->value('id'),
            'rating' => $rating,
            'comment' => $comment,
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
