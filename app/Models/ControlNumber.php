<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ControlNumber extends Model
{
    protected $fillable = [
        'number',
        'type',
        'amount',
        'payee_name',
        'description',
        'status',
        'generated_by',
        'academic_year',
        'student_id',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'generated_by');
    }
    
    public function registration()
    {
        return $this->belongsTo(Registration::class, 'student_id');
    }
}
