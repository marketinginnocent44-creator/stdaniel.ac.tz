<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamMisconduct extends Model
{
    protected $fillable = [
        'exam_schedule_id',
        'registration_id',
        'incident_type',
        'description',
        'supporting_documents',
        'decision',
        'status',
        'reported_by',
    ];

    public function schedule()
    {
        return $this->belongsTo(ExamSchedule::class, 'exam_schedule_id');
    }

    public function student()
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    public function reporter()
    {
        return $this->belongsTo(Staff::class, 'reported_by');
    }
}
