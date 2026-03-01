<?php

namespace Database\Seeders;

use App\Models\Criteria;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create some standard criteria and ensure total weight = 100
        $items = [
            ['name' => 'Kualitas Kerja', 'weight' => 40],
            ['name' => 'Kecepatan Kerja', 'weight' => 30],
            ['name' => 'Kedisiplinan', 'weight' => 20],
            ['name' => 'Inisiatif', 'weight' => 10],
        ];

        foreach ($items as $item) {
            Criteria::create($item);
        }

        // add a few random ones
        // Criteria::factory(3)->create();
    }
}
