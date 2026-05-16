<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
        'code',
        'category_id',
        'description',
        'duration',
        'image',
        'order',
        'is_active',
        'fee',
        'semesters',
        'installment_1',
        'installment_2',
        'uniform_fee',
        'stationery_fee',
        'form_fee',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship with subjects
    public function subjects()
    {
        return $this->hasMany(CourseSubject::class)->where('is_active', true)->orderBy('semester');
    }

    // Get subjects by semester
    public function getSubjectsBySemester($semester)
    {
        return $this->hasMany(CourseSubject::class)->where('semester', $semester)->where('is_active', true)->get();
    }

    // Get active courses
    public static function getActive()
    {
        return self::where('is_active', true)
                   ->orderBy('order')
                   ->orderBy('name')
                   ->get();
    }

    // Get courses by category
    public static function getByCategory($categoryId)
    {
        return self::where('is_active', true)
                   ->where('category_id', $categoryId)
                   ->orderBy('order')
                   ->get();
    }

    // Relationship with registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
