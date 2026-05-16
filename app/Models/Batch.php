<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = ['name', 'prefix', 'start_number', 'last_number', 'is_active', 'academic_year'];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
