<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationDocument extends Model
{
    protected $fillable = [
        'registration_id',
        'document_type',
        'file_path',
        'status',
        'rejection_reason',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}
