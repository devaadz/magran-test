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
        // users
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // additional seeders
        $this->call([
            EmployeeSeeder::class,
            CriteriaSeeder::class,
            // create an admin user
            \Database\Seeders\AdminUserSeeder::class,
            // ensure evaluations/reports seeded
            \Database\Seeders\ReportSeeder::class,
        ]);

    }
}
