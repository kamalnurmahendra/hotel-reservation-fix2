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
        // Seed default admin account
        User::updateOrCreate(
            ['email' => 'admin@hotel.test'],
            [
                'name' => 'Administrator',
                // Default password: admin12345
                'password' => bcrypt('admin12345'),
            ]
        );

        // Example regular user
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // Seed hotel data
        $this->call([
            HotelSeeder::class,
            BlogSeeder::class,
        ]);
    }
}
