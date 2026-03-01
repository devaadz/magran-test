<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'admin@example.com';

        if (User::where('email', $email)->exists()) {
            return;
        }

        User::create([
            'name' => 'Administrator',
            'email' => $email,
            // password will be hashed by the model cast, but ensure bcrypt for compatibility
            'password' => bcrypt('admin123'),
        ]);
    }
}
