<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplianceRecord extends Model
{
    protected $fillable = ['title', 'status', 'deadline', 'category'];
    protected $casts = ['deadline' => 'date'];
}
