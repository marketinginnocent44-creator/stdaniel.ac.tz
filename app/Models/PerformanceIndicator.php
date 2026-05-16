<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceIndicator extends Model
{
    protected $fillable = ['kpi_name', 'value', 'health_status', 'category'];
}
