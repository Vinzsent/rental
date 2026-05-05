<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@gamil.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin'),
            'role' => 'admin',
        ]);

        // Default Items
        \App\Models\Item::create([
            'item_name' => 'Plastic Chair (White)',
            'category' => 'chair',
            'total_quantity' => 100,
            'available_quantity' => 100,
            'rental_price' => 10.00,
        ]);

        \App\Models\Item::create([
            'item_name' => 'Rectangular Table (6ft)',
            'category' => 'table',
            'total_quantity' => 20,
            'available_quantity' => 20,
            'rental_price' => 50.00,
        ]);
    }
}
