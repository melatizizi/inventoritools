<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InventoryItem;

class InventoryItemSeeder extends Seeder
{
    public function run(): void
    {
        InventoryItem::insert([
            [
                'name' => 'Obeng Set',
                'type' => 'Perkakas',
                'description' => 'Set obeng berbagai ukuran',
                'category' => 'perkakas',
                'total' => 10,
                'borrowed' => 2,
            ],
            [
                'name' => 'Besi Hollow',
                'type' => 'Material',
                'description' => 'Bahan baku besi hollow 4x4',
                'category' => 'bahan baku',
                'total' => 50,
                'borrowed' => 5,
            ],
            [
                'name' => 'Kabel LAN Cat6',
                'type' => 'Kabel',
                'description' => 'Kabel jaringan Cat6 untuk infrastruktur TI',
                'category' => 'bahan baku',
                'total' => 200,
                'borrowed' => 20,
            ],
            [
                'name' => 'Konektor RJ45',
                'type' => 'Konektor',
                'description' => 'Konektor untuk kabel jaringan',
                'category' => 'bahan baku',
                'total' => 500,
                'borrowed' => 50,
            ],
            [
                'name' => 'Laptop Dell',
                'type' => 'Device',
                'description' => 'Laptop untuk operasional',
                'category' => 'device',
                'total' => 5,
                'borrowed' => 1,
            ],
            [
                'name' => 'Printer Rusak',
                'type' => 'Device',
                'description' => 'Printer tidak bisa digunakan',
                'category' => 'device rusak',
                'total' => 2,
                'borrowed' => 0,
            ],
        ]);
    }
}
