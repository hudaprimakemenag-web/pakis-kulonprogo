<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class report extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'academic_year_id',
        'teacher_name',
        'average_score',
        'score_above_count',
        'link',
        'semester',
    ];

    public $timestamps = true;
}
