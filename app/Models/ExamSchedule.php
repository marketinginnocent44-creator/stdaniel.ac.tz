<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    protected $fillable = [
        'exam_id',
        'course_id',
        'subject_id',
        'exam_date',
        'start_time',
        'end_time',
        'venue_id',
        'invigilator_id',
        'status',
    ];

    protected $casts = [
        'exam_date' => 'date',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function subject()
    {
        return $this->belongsTo(CourseSubject::class, 'subject_id');
    }

    public function venue()
    {
        return $this->belongsTo(ExamVenue::class, 'venue_id');
    }

    public function invigilator()
    {
        return $this->belongsTo(Staff::class, 'invigilator_id');
    }

    public function marks()
    {
        return $this->hasMany(ExamMark::class);
    }

    public function misconducts()
    {
        return $this->hasMany(ExamMisconduct::class);
    }
}
