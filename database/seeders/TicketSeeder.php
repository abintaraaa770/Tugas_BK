<?php

namespace Database\Seeders;

use App\Models\Tiket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tikets = [
            [
                'id' => 1,
                'event_id' => 1,
                'tipe' => 'premium',
                'harga' => 1500000,
                'stok' => 50,
            ],
            [
                'id' => 2,
                'event_id' => 1,
                'tipe' => 'reguler',
                'harga' => 500000,
                'stok' => 100,
            ],
            [
                'id' => 3,
                'event_id' => 2,
                'tipe' => 'reguler',
                'harga' => 200000,
                'stok' => 150,
            ],
            [
                'id' => 4,
                'event_id' => 3,
                'tipe' => 'reguler',
                'harga' => 50000,
                'stok' => 200,
            ],
        ];

        foreach ($tikets as $tiket) {
            Tiket::create($tiket);
        }
    }
}
