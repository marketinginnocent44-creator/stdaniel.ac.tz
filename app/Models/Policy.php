<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = ['title', 'category', 'status', 'submitted_by', 'description', 'last_updated_at'];
    protected $casts = ['last_updated_at' => 'datetime'];
}
