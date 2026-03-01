<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::orderBy('name')->get();

        // If an employee is selected, prepare the report data so view can render charts
        $stats = null;
        $employee = null;
        $evaluations = collect();
        $chartData = ['labels' => [], 'scores' => []];
        $criteriaAverage = [];

        if ($request->filled('employee_id')) {
            $employeeId = $request->query('employee_id');
            $employee = Employee::findOrFail($employeeId);
            $startDate = $request->query('start_date');
            $endDate = $request->query('end_date');

            $query = Evaluation::where('employee_id', $employeeId)
                ->with('details.criteria')
                ->orderBy('created_at', 'desc');

            if ($startDate) {
                $query->whereDate('created_at', '>=', Carbon::parse($startDate));
            }

            if ($endDate) {
                $query->whereDate('created_at', '<=', Carbon::parse($endDate));
            }

            $evaluations = $query->get();

            // prepare data for chart
            $chartData = [
                'labels' => $evaluations->pluck('period')->toArray(),
                'scores' => $evaluations->pluck('total_score')->toArray(),
            ];

            // prepare average by criteria
            if ($evaluations->isNotEmpty()) {
                $allCriteria = $evaluations->first()->details->pluck('criteria');
                foreach ($allCriteria as $criteria) {
                    $avgScore = $evaluations->flatMap(function ($eval) use ($criteria) {
                        return $eval->details->where('criteria_id', $criteria->id);
                    })->avg('score');

                    $criteriaAverage[$criteria->name] = round((float) ($avgScore ?? 0), 2);
                }
            }

            // prepare stats
            $stats = [
                'total' => $evaluations->count(),
                'average' => round((float) ($evaluations->avg('total_score') ?? 0), 2),
                'highest' => round((float) ($evaluations->max('total_score') ?? 0), 2),
                'lowest' => round((float) ($evaluations->min('total_score') ?? 0), 2),
            ];
        }

        return view('reports.index', compact('employees', 'employee', 'evaluations', 'chartData', 'criteriaAverage', 'stats'));
    }

    public function show(Request $request, $employeeId)
    {
        // Redirect to index with query params so the same view handles rendering
        $params = ['employee_id' => $employeeId];
        if ($request->query('start_date')) $params['start_date'] = $request->query('start_date');
        if ($request->query('end_date')) $params['end_date'] = $request->query('end_date');

        return redirect()->route('reports.index', $params);
    }
}
