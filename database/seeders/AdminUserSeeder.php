<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [ 'email' => 'admin@pindad.co.id' ],
            [
                'name' => 'Admin',
                'email' => 'admin@pindad.co.id',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
