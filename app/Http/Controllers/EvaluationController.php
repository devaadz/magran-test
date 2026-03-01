<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\EvaluationDetail;
use App\Models\Employee;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $query = Evaluation::with('employee');

        // Filter by employee name
        if ($request->filled('employee_name')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->employee_name . '%');
            });
        }

        // Filter by department
        if ($request->filled('department')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->start_date));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->end_date));
        }

        // Filter by period
        if ($request->filled('period')) {
            $query->where('period', 'like', '%' . $request->period . '%');
        }

        // Get pagination count from request, default 10
        $perPage = $request->input('per_page', 10);
        $evaluations = $query->latest()->paginate($perPage);

        // Get unique departments for filter dropdown
        $departments = Employee::select('department')->distinct()->orderBy('department')->get();

        return view('evaluations.index', compact('evaluations', 'departments'));
    }

    public function create()
    {
        $employees = Employee::all();
        $criteria = Criteria::all();

        return view('evaluations.create', compact('employees','criteria'));
    }

    public function edit(Evaluation $evaluation)
    {
        $employees = Employee::all();
        $criteria = Criteria::all();

        // load existing scores
        $evaluation->load('details');
        $scores = $evaluation->details->pluck('score', 'criteria_id')->toArray();
        return view('evaluations.edit', compact('employees','criteria','evaluation','scores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period' => 'required|string',
            'scores' => 'required|array',
            'scores.*' => 'numeric|min:0|max:100',
        ]);

        $evaluation = Evaluation::create([
            'employee_id' => $request->employee_id,
            'evaluator_id' => Auth::id(),
            'period' => $request->period,
        ]);

        $total = 0;

        foreach ($request->scores as $criteria_id => $score) {
            $criteria = Criteria::find($criteria_id);
            $weighted = $score * ($criteria->weight / 100);

            $total += $weighted;

            EvaluationDetail::create([
                'evaluation_id' => $evaluation->id,
                'criteria_id' => $criteria_id,
                'score' => $score
            ]);
        }

        // clamp total to maximum 100
        $total = min($total, 100);
        $evaluation->update([
            'total_score' => round($total, 2)
        ]);

        return redirect()->route('evaluations.index')
            ->with('success','Penilaian berhasil disimpan');
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'period' => 'required|string',
            'scores' => 'required|array',
            'scores.*' => 'numeric|min:0|max:100',
        ]);

        $evaluation->update([
            'employee_id' => $request->employee_id,
            'period' => $request->period,
        ]);

        // remove old details then recreate to ensure weights updated
        $evaluation->details()->delete();

        $total = 0;
        foreach ($request->scores as $criteria_id => $score) {
            $criteria = Criteria::find($criteria_id);
            $weighted = $score * ($criteria->weight / 100);
            $total += $weighted;

            EvaluationDetail::create([
                'evaluation_id' => $evaluation->id,
                'criteria_id' => $criteria_id,
                'score' => $score
            ]);
        }

        $total = min($total, 100);
        $evaluation->update(['total_score' => round($total, 2)]);

        return redirect()->route('evaluations.show', $evaluation)
            ->with('success', 'Penilaian berhasil diperbarui');
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load('employee','details.criteria');
        return view('evaluations.show', compact('evaluation'));
    }

    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();
        return back()->with('success','Data dihapus');
    }
}