<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamVenue extends Model
{
    protected $fillable = [
        'name',
        'capacity',
        'description',
    ];

    public function schedules()
    {
        return $this->hasMany(ExamSchedule::class, 'venue_id');
    }
}
