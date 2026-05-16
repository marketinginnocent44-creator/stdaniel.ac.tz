<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoverningCouncilDecision extends Model
{
    protected $fillable = ['meeting_date', 'agenda_title', 'decision_summary', 'status'];
    protected $casts = ['meeting_date' => 'date'];
}
