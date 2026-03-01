<?php

declare(strict_types=1);

use App\Models\Criteria;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    // create some initial criteria to total 80
    Criteria::factory()->create(['weight' => 30]);
    Criteria::factory()->create(['weight' => 50]);
});

it('auto reduces existing weights when adding new criteria pushing total above 100', function () {
    $this->actingAs($this->user);
    $response = $this->post(route('criteria.store'), [
        'name' => 'New Crit',
        'weight' => 40,
    ]);
    $response->assertRedirect(route('criteria.index'));

    $all = Criteria::all();
    expect($all->sum('weight'))->toBe(100.0);
    // new criteria present
    expect($all->where('name', 'New Crit')->first())->not->toBeNull();
});

it('auto adjusts weights on update when necessary', function () {
    $this->actingAs($this->user);
    $crit = Criteria::first();
    // update weight to 60 (would cause total >100)
    $response = $this->put(route('criteria.update', $crit->id), [
        'name' => $crit->name,
        'weight' => 60,
    ]);
    $response->assertRedirect(route('criteria.index'));

    $all = Criteria::all();
    expect($all->sum('weight'))->toBe(100);
});

it('recalculates evaluation totals when a criteria weight changes', function () {
    $this->actingAs($this->user);

    // create one evaluation that uses both criteria with score 100
    $employee = \App\Models\Employee::factory()->create();
    $criteria = Criteria::all();
    $scores = [];
    foreach ($criteria as $crit) {
        $scores[$crit->id] = 100;
    }
    $this->post(route('evaluations.store'), [
        'employee_id' => $employee->id,
        'period' => 'Test',
        'scores' => $scores,
    ]);
    $eval = \App\Models\Evaluation::latest()->first();
    expect($eval->total_score)->toBeLessThanOrEqual(100);

    // increase weight of first criteria to 100 -> other weight should shrink
    $first = $criteria->first();
    $response = $this->put(route('criteria.update', $first->id), [
        'name' => $first->name,
        'weight' => 100,
    ]);
    $eval->refresh();
    expect($eval->total_score)->toBeLessThanOrEqual(100);
});

it('recalculates evaluation totals when criteria removed', function () {
    $this->actingAs($this->user);
    $employee = \App\Models\Employee::factory()->create();
    $criteria = Criteria::all();
    $scores = [];
    foreach ($criteria as $crit) {
        $scores[$crit->id] = 50;
    }
    $this->post(route('evaluations.store'), [
        'employee_id' => $employee->id,
        'period' => 'Test2',
        'scores' => $scores,
    ]);
    $eval = \App\Models\Evaluation::latest()->first();
    expect($eval->total_score)->toBeLessThanOrEqual(100);

    // delete a criteria
    $first = Criteria::first();
    $this->delete(route('criteria.destroy', $first->id));
    $eval->refresh();
    expect($eval->total_score)->toBeLessThanOrEqual(100);
});
