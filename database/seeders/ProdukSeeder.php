<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID'); // Use Indonesian locale for Faker

        for ($i = 0; $i < 50; $i++) {
            Produk::create([
                'nama_produk' => $faker->randomElement([
                    'Smartphone ' . $faker->word(),
                    'Laptop Gaming ' . $faker->word(),
                    'Smart TV ' . $faker->word(),
                    'Headphone Wireless ' . $faker->word(),
                    'Smartwatch ' . $faker->word(),
                    'Kamera Digital ' . $faker->word(),
                    'Speaker Bluetooth ' . $faker->word(),
                    'Drone ' . $faker->word(),
                    'Tablet ' . $faker->word(),
                    'Power Bank ' . $faker->word(),
                ]) . ' ' . $faker->randomNumber(3, true), // Add some random numbers to make names unique
                'rating' => $faker->randomFloat(1, 3.0, 5.0),
                'deskripsi' => $faker->paragraph(3),
                'harga' => $faker->randomFloat(2, 500000, 15000000),
                'jumlah_yang_terjual' => $faker->numberBetween(10, 1000),
                'sisa_stok' => $faker->numberBetween(0, 200),
            ]);
        }
    }
}
