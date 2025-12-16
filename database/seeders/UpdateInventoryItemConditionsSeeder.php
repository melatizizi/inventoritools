<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UpdateInventoryItemConditionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\InventoryItem::whereNull('condition')->update(['condition' => 'baru']);
        \App\Models\InventoryItem::where('condition', 'rusak ringan')->update(['condition' => 'rusak']);
    }
}
