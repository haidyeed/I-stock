<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! User::where('email', 'user@test.com')->exists()) {
            User::factory()->create([
                'name' => 'User Name',
                'email' => 'user@test.com',
                'password' => Hash::make('12345678'),
            ]);
        }

        User::factory(100)->create();

        $this->call([
            InventoryItemSeeder::class,
            WarehouseSeeder::class,
            StockSeeder::class
        ]);

    }
}
