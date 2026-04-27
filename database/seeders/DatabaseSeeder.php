<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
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
        // Seed test user
        User::factory()->create([
            'firstname' => 'Test1',
            'lastname' => 'User3',
            'email' => 'test1232@example.com',
        ]);

        // Seed sample vehicles
        Vehicle::factory(15)->create();
    }
}
