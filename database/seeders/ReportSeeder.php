<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delegate to EvaluationSeeder which generates evaluation data used by reports
        $this->call([EvaluationSeeder::class]);
    }
}
