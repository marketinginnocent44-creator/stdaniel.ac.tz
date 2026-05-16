<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'date_of_birth',
        'place_of_birth',
        'religion',
        'gender',
        'address',
        'residential_area',
        'city',
        'state',
        'zip_code',
        'course_id',
        'course_name',
        'program',
        'previous_education',
        'sponsor',
        'joining_date',
        'parent_name',
        'parent_residential_area',
        'parent_phone',
        'health_persistence_matter',
        'health_explanation',
        'has_disability',
        'disability_type',
        'message',
        'qualification_score',
        'student_id',
        'national_id',
        'year_of_study',
        'enrollment_status',
        'enrolled_at',
        'admission_date',
        'profile_photo',
        'internal_notes',
        'status',
        'batch_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Relationship with Batch
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relationship with Documents
    public function documents()
    {
        return $this->hasMany(RegistrationDocument::class);
    }

    // Relationship with Messages
    public function messages()
    {
        return $this->hasMany(AdmissionMessage::class);
    }

    // Relationship with Invoices/Payments
    public function invoices()
    {
        return $this->hasMany(InvoiceRequest::class);
    }

    // Accessor: Total course fee based on the enrolled course fee structure
    public function getTotalCourseFeeAttribute()
    {
        $course = $this->course;
        if (!$course) {
            return 0;
        }
        return ($course->fee ?? 0)
            + ($course->installment_1 ?? 0)
            + ($course->installment_2 ?? 0)
            + ($course->uniform_fee ?? 0)
            + ($course->stationery_fee ?? 0)
            + ($course->form_fee ?? 0);
    }
}
