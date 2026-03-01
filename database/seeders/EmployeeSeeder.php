<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create some fake employees
        Employee::factory(20)->create();

        // optionally add some specific entries
        Employee::create([
            'name' => 'Budi Santoso',
            'position' => 'Manager',
            'department' => 'Finance',
        ]);
    }
}
