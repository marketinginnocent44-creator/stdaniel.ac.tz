<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'name',
        'type',
        'academic_year',
        'semester',
        'status',
    ];

    public function schedules()
    {
        return $this->hasMany(ExamSchedule::class);
    }
}
