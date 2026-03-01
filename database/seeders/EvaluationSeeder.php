<?php

namespace Database\Seeders;

use App\Models\Evaluation;
use App\Models\EvaluationDetail;
use App\Models\Employee;
use App\Models\Criteria;
use App\Models\User;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create();

        $employees = Employee::all();
        $criteria = Criteria::all();

        if ($employees->isEmpty() || $criteria->isEmpty()) {
            $this->command->warn('Employees or Criteria not found. Seeder skipped.');
            return;
        }

        // 🔒 VALIDASI TOTAL BOBOT HARUS 100
        $totalWeight = $criteria->sum('weight');

        if ($totalWeight != 100) {
            $this->command->error("Total bobot kriteria harus 100%. Sekarang: $totalWeight%");
            return;
        }

        foreach ($employees as $employee) {

            // 1–2 evaluasi per karyawan
            $evaluationCount = rand(1, 2);

            for ($i = 0; $i < $evaluationCount; $i++) {

                $periodDate = now()->subMonths(rand(0, 6));
                $period = $periodDate->format('F Y');

                // Hindari duplikat periode untuk karyawan yang sama
                $exists = Evaluation::where('employee_id', $employee->id)
                    ->where('period', $period)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $evaluation = Evaluation::create([
                    'employee_id' => $employee->id,
                    'evaluator_id' => $user->id,
                    'period' => $period,
                    'total_score' => 0,
                ]);

                $totalScore = 0;

                foreach ($criteria as $crit) {

                    $score = rand(60, 100); // biar gak jelek-jelek amat 😎

                    $weightedScore = $score * ($crit->weight / 100);
                    $totalScore += $weightedScore;

                    EvaluationDetail::create([
                        'evaluation_id' => $evaluation->id,
                        'criteria_id' => $crit->id,
                        'score' => $score,
                    ]);
                }

                // Pastikan tidak lebih dari 100
                $totalScore = round(min($totalScore, 100), 2);


                $evaluation->update([
                    'total_score' => $totalScore
                ]);
            }
        }

        $this->command->info('Evaluation Seeder completed successfully.');
    }

}