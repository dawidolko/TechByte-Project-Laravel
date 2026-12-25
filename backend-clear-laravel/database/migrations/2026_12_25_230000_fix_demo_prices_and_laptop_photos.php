<?php

/*
 * Corrects the demo catalogue in a database that was seeded earlier: six products
 * cost more than their crossed-out old price, and three laptops showed the photos
 * of another make. Only rows that still hold the seeded values are changed, and an
 * empty database is left to the seeders.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PRICES = [
        6 => [732, 650],
        11 => [1578, 1536],
        12 => [1294, 1242],
        65 => [585, 535],
        66 => [2000, 1950],
        89 => [80, 70],
    ];

    private const PHOTOS = [
        13 => [
            'wrong' => ['laptop4v1.webp', 'laptop4v2.webp', 'laptop4v3.webp', 'laptop4v4.webp', 'laptop4v5.webp', 'laptop4v6.webp', 'laptop4v7.webp'],
            'right' => ['laptop8v1.webp', 'laptop8v2.webp', 'laptop8v3.webp', 'laptop8v4.webp', 'laptop8v5.webp', 'laptop8v6.webp'],
        ],
        15 => [
            'wrong' => ['laptop7v1.webp', 'laptop7v2.webp', 'laptop7v3.webp', 'laptop7v4.webp', 'laptop7v5.webp'],
            'right' => ['laptop9v1.webp', 'laptop9v2.jpg', 'laptop9v3.webp', 'laptop9v4.jpg', 'laptop9v5.jpg', 'laptop9v6.webp'],
        ],
        16 => [
            'wrong' => ['laptop8v1.webp', 'laptop8v2.webp', 'laptop8v3.webp', 'laptop8v4.webp', 'laptop8v5.webp', 'laptop8v6.webp'],
            'right' => ['laptop7v1.webp', 'laptop7v2.webp', 'laptop7v3.webp', 'laptop7v4.webp', 'laptop7v5.webp'],
        ],
    ];

    public function up(): void
    {
        foreach (self::PRICES as $id => [$higher, $lower]) {
            $this->setPrices($id, [$higher, $lower], [$lower, $higher]);
        }
        foreach (self::PHOTOS as $id => $sets) {
            $this->setPhotos($id, $sets['wrong'], $sets['right']);
        }
    }

    public function down(): void
    {
        foreach (self::PRICES as $id => [$higher, $lower]) {
            $this->setPrices($id, [$lower, $higher], [$higher, $lower]);
        }
        foreach (self::PHOTOS as $id => $sets) {
            $this->setPhotos($id, $sets['right'], $sets['wrong']);
        }
    }

    private function setPrices(int $id, array $from, array $to): void
    {
        DB::table('products')
            ->where('id', $id)
            ->where('PRICE', $from[0])
            ->where('OLD_PRICE', $from[1])
            ->update(['PRICE' => $to[0], 'OLD_PRICE' => $to[1]]);
    }

    private function setPhotos(int $id, array $from, array $to): void
    {
        $current = DB::table('photos_products')->where('PRODUCTS_ID', $id)->orderBy('id')->pluck('PATH')->all();
        if ($current !== $from) {
            return;
        }

        DB::table('photos_products')->where('PRODUCTS_ID', $id)->delete();
        DB::table('photos_products')->insert(
            array_map(fn (string $path) => ['PRODUCTS_ID' => $id, 'PATH' => $path], $to)
        );
    }
};
