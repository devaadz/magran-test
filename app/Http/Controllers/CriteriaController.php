<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index()
    {
        $criteria = Criteria::all();
        return view('criteria.index', compact('criteria'));
    }

    public function create()
    {
        return view('criteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'weight' => 'required|numeric|min:1|max:100'
        ]);

        $weight = (float) $request->weight;

        // normalize existing criteria weights if total exceeds 100
        $this->normalizeWeights($weight);

        Criteria::create([
            'name' => $request->name,
            'weight' => $weight,
        ]);

        return redirect()->route('criteria.index')
            ->with('success','Kriteria berhasil ditambahkan');
    }

    public function edit($id)
    {
        $criteria = Criteria::findOrFail($id);
        return view('criteria.edit', compact('criteria'));
    }

    public function update(Request $request, $id)
    {
        $criteria = Criteria::findOrFail($id);
        $request->validate([
            'name' => 'required|string',
            'weight' => 'required|numeric|min:1|max:100'
        ]);

        $weight = (float) $request->weight;

        // normalize other weights (exclude this one) if necessary
        $this->normalizeWeights($weight, $criteria->id);

        $criteria->update([
            'name' => $request->name,
            'weight' => $weight,
        ]);

        // recalculate totals for any evaluations that include this criteria
        $this->recalculateEvaluationTotals($criteria->id);

        return redirect()->route('criteria.index')
            ->with('success','Kriteria berhasil diupdate');
    }

    /**
     * Reduce existing criteria weights so that total (existing + newWeight) <=100.
     * If an $excludeId is provided, that criteria is ignored (for updates).
     */
    protected function normalizeWeights(float $newWeight, ?int $excludeId = null): void
    {
        $existing = Criteria::when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))->get();
        $sumExisting = $existing->sum('weight');

        $targetRemaining = 100 - $newWeight;
        if ($targetRemaining < 0) {
            $targetRemaining = 0;
        }

        if ($sumExisting <= 0) {
            return;
        }

        // if existing sum already below or equal target no need to adjust
        if ($sumExisting <= $targetRemaining) {
            return;
        }

        $factor = $targetRemaining / $sumExisting;
        foreach ($existing as $crit) {
            $crit->weight = round($crit->weight * $factor, 2);
            $crit->save();
        }
    }

    public function destroy($id)
    {
        $criteria = Criteria::findOrFail($id);
        $criteria->delete();

        // also recalc all evaluation totals since weight removed
        $this->recalculateEvaluationTotals();

        return redirect()->route('criteria.index')
            ->with('success','Kriteria dihapus');
    }

    /**
     * Recalculate total_score for evaluations. If criteriaId provided, only those related.
     */
    protected function recalculateEvaluationTotals(?int $criteriaId = null): void
    {
        $query = \App\Models\Evaluation::query();
        if ($criteriaId) {
            $query->whereHas('details', function ($q) use ($criteriaId) {
                $q->where('criteria_id', $criteriaId);
            });
        }

        $evaluations = $query->with('details.criteria')->get();
        foreach ($evaluations as $eval) {
            $total = 0;
            foreach ($eval->details as $detail) {
                $total += $detail->score * ($detail->criteria->weight / 100);
            }
            $total = min($total, 100);
            $eval->update(['total_score' => round($total, 2)]);
        }
    }
}