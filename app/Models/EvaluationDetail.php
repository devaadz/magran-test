<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class EvaluationDetail extends Model
{

    use HasFactory;
    protected $fillable = [
        'evaluation_id',
        'criteria_id',
        'score'
    ];

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }
}
