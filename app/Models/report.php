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

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function academic_year()
    {
        return $this->belongsTo(academic_year::class, 'academic_year_id');
    }

    public $timestamps = true;
}
