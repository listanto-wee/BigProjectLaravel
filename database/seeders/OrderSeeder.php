<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->insert([

            [
                'customer_id' => 1,
                'created_by' => 1,
                'order_code' => 'ORD-2026-001',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-03',
                'total_price' => 500000,
                'deposit' => 100000,
                'status' => 'completed',
                'returned_at' => '2026-12-03 16:00:00',
                'notes' => 'Barang dikembalikan dalam kondisi baik.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 2,
                'created_by' => 1,
                'order_code' => 'ORD-2026-002',
                'start_date' => '2026-12-18',
                'end_date' => '2026-12-20',
                'total_price' => 750000,
                'deposit' => 150000,
                'status' => 'ongoing',
                'returned_at' => null,
                'notes' => 'Untuk keperluan dokumentasi acara.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 1,
                'created_by' => 1,
                'order_code' => 'ORD-2026-003',
                'start_date' => '2026-12-22',
                'end_date' => '2026-12-24',
                'total_price' => 350000,
                'deposit' => 100000,
                'status' => 'confirmed',
                'returned_at' => null,
                'notes' => 'Penyewaan kedua customer.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 3,
                'created_by' => 1,
                'order_code' => 'ORD-2026-004',
                'start_date' => '2026-12-25',
                'end_date' => '2026-12-27',
                'total_price' => 1200000,
                'deposit' => 300000,
                'status' => 'draft',
                'returned_at' => null,
                'notes' => 'Menunggu konfirmasi customer.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 4,
                'created_by' => 1,
                'order_code' => 'ORD-2026-005',
                'start_date' => '2026-12-05',
                'end_date' => '2026-12-07',
                'total_price' => 900000,
                'deposit' => 200000,
                'status' => 'completed',
                'returned_at' => '2026-12-07 14:30:00',
                'notes' => 'Sewa kamera untuk acara pernikahan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 2,
                'created_by' => 1,
                'order_code' => 'ORD-2026-006',
                'start_date' => '2026-12-21',
                'end_date' => '2026-12-23',
                'total_price' => 450000,
                'deposit' => 100000,
                'status' => 'confirmed',
                'returned_at' => null,
                'notes' => 'Penyewaan kedua customer.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 5,
                'created_by' => 1,
                'order_code' => 'ORD-2026-007',
                'start_date' => '2026-12-10',
                'end_date' => '2026-12-12',
                'total_price' => 600000,
                'deposit' => 150000,
                'status' => 'cancelled',
                'returned_at' => null,
                'notes' => 'Customer membatalkan pesanan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 3,
                'created_by' => 1,
                'order_code' => 'ORD-2026-008',
                'start_date' => '2026-12-15',
                'end_date' => '2026-12-17',
                'total_price' => 800000,
                'deposit' => 200000,
                'status' => 'completed',
                'returned_at' => '2026-12-17 17:00:00',
                'notes' => 'Barang sudah diperiksa dan diterima.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 4,
                'created_by' => 1,
                'order_code' => 'ORD-2026-009',
                'start_date' => '2026-12-26',
                'end_date' => '2026-12-28',
                'total_price' => 1500000,
                'deposit' => 300000,
                'status' => 'draft',
                'returned_at' => null,
                'notes' => 'Penyewaan perangkat untuk produksi video.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'customer_id' => 5,
                'created_by' => 1,
                'order_code' => 'ORD-2026-010',
                'start_date' => '2026-12-19',
                'end_date' => '2026-12-21',
                'total_price' => 400000,
                'deposit' => 100000,
                'status' => 'ongoing',
                'returned_at' => null,
                'notes' => 'Penyewaan kedua customer.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
