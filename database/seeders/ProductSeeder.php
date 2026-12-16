<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Kamera',
                'name' => 'Kamera Mirrorless Full Frame',
                'brand' => 'Sony',
                'model' => 'A7 III',
                'description' => 'Kamera serbaguna untuk foto event, liputan, dan video 4K.',
                'specifications' => [
                    'sensor' => '24.2 MP Full-Frame Exmor R CMOS',
                    'video' => '4K 30fps / 1080p 120fps',
                    'baterai' => 'NP-FZ100',
                    'kelengkapan' => ['Body Kamera', '2 Baterai', 'Charger', 'Strap', 'Tas'],
                ],
                'price_per_day' => 250000.00,
                'stock' => 4,
                'image' => 'products/sony-a7iii.jpg',
            ],
            [
                'category' => 'Audio',
                'name' => 'Wireless Microphone Dual',
                'brand' => 'DJI',
                'model' => 'Mic 2',
                'description' => 'Sistem mikrofon nirkabel dengan kualitas suara jernih untuk konten dan event.',
                'specifications' => [
                    'jangkauan' => 'Hingga 250 meter (tanpa halangan)',
                    'baterai_tx_rx' => 'Hingga 6 jam',
                    'baterai_charging_case' => 'Hingga 18 jam',
                    'kelengkapan' => ['2 Transmitter', '1 Receiver', 'Charging Case', 'Windscreen'],
                ],
                'price_per_day' => 100000.00,
                'stock' => 6,
                'image' => 'products/dji-mic-2.jpg',
            ],
            [
                'category' => 'Lighting',
                'name' => 'LED Video Light COB',
                'brand' => 'Godox',
                'model' => 'SL60II Bi-Color',
                'description' => 'Lampu studio ringkas dengan pengaturan suhu warna fleksibel.',
                'specifications' => [
                    'daya' => '75W',
                    'color_temperature' => '2800K - 6500K',
                    'cri_tlci' => 'CRI 96+ / TLCI 97+',
                    'kelengkapan' => ['Unit Lampu', 'Reflector', 'Kabel Power', 'Pelindung Lampu'],
                ],
                'price_per_day' => 85000.00,
                'stock' => 5,
                'image' => 'products/godox-sl60ii-bi.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}