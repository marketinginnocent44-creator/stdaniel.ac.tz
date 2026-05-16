<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExecutiveReport extends Model
{
    protected $fillable = ['title', 'author', 'summary', 'content'];
}
