<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Master extends Model
{
    use HasFactory;
    public $incrementing = false;   // nonaktifkan auto-increment
    protected $keyType = 'string';  // karena UUID berupa string

    protected $fillable = [
        'nama',
        'tipe',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public $timestamps = true;
}
