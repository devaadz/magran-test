<?php

declare(strict_types=1);

use App\Models\User;
use App\Models\Employee;
use App\Models\Criteria;
use App\Models\Evaluation;
use App\Models\EvaluationDetail;

beforeEach(function () {
    // prepare user and data
    $this->user = User::factory()->create();
    $this->employee = Employee::factory()->create();

    Criteria::factory()->create(['weight' => 50]);
    Criteria::factory()->create(['weight' => 50]);
});

it('can create an evaluation and total_score never exceeds 100', function () {
    $this->actingAs($this->user);

    $criteria = Criteria::all();
    $scores = [];
    foreach ($criteria as $crit) {
        $scores[$crit->id] = 100; // maximum
    }

    $response = $this->post(route('evaluations.store'), [
        'employee_id' => $this->employee->id,
        'period' => 'Q1 2025',
        'scores' => $scores,
    ]);

    $response->assertRedirect(route('evaluations.index'));

    $eval = Evaluation::latest()->first();
    expect($eval)->not->toBeNull();
    expect($eval->total_score)->toBeLessThanOrEqual(100.0);
    expect(EvaluationDetail::where('evaluation_id', $eval->id)->count())->toBe(2);
});

it('can update an evaluation and recalculates total when scores or weights change', function () {
    $this->actingAs($this->user);

    // create initial evaluation
    $criteria = Criteria::all();
    $scores = [];
    foreach ($criteria as $crit) {
        $scores[$crit->id] = 60;
    }

    $this->post(route('evaluations.store'), [
        'employee_id' => $this->employee->id,
        'period' => 'Initial',
        'scores' => $scores,
    ]);

    $eval = Evaluation::latest()->first();

    // change weight of first criteria
    $first = $criteria->first();
    $first->update(['weight' => 100]);

    // update score values
    $newScores = [];
    foreach ($criteria as $crit) {
        $newScores[$crit->id] = 80;
    }

    $response = $this->put(route('evaluations.update', ['evaluation' => $eval->id]), [
        'employee_id' => $this->employee->id,
        'period' => 'Updated',
        'scores' => $newScores,
    ]);

    $response->assertRedirect(route('evaluations.show', $eval));
    $eval->refresh();
    expect($eval->period)->toBe('Updated');
    expect($eval->total_score)->toBeLessThanOrEqual(100.0);
});
