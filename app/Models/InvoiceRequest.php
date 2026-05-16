<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceRequest extends Model
{
    protected $fillable = [
        'registration_id',
        'course_id',
        'payment_type',
        'type',
        'description',
        'amount',
        'notes',
        'status',
        'processed_at',
        'invoice_number',
        'paid_at',
        'payment_method',
        'control_number_fee',
        'control_number_other',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'processed_at' => 'datetime',
        'paid_at'      => 'datetime',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}