<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Evaluation extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'evaluator_id',
        'total_score',
        'period'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }

    public function details()
    {
        return $this->hasMany(EvaluationDetail::class);
    }
}
