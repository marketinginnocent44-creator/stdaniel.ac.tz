<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamMark extends Model
{
    protected $fillable = [
        'exam_schedule_id',
        'registration_id',
        'marks',
        'grade',
        'points',
        'status',
        'approved_by',
    ];

    public function schedule()
    {
        return $this->belongsTo(ExamSchedule::class, 'exam_schedule_id');
    }

    public function student()
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    public function approver()
    {
        return $this->belongsTo(Staff::class, 'approved_by');
    }
}
