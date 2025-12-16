<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SetDefaultCompletenessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\InventoryItem::query()->update([
            'completeness' => false,
            'completeness_notes' => 'Tidak ada keterangan',
        ]);
    }
}
