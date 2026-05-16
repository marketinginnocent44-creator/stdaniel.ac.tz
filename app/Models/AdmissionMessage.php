<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionMessage extends Model
{
    protected $fillable = [
        'registration_id',
        'sender_type',
        'sender_id',
        'message',
        'is_read',
        'assigned_office',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function sender()
    {
        if ($this->sender_type === 'staff') {
            return $this->belongsTo(Staff::class, 'sender_id');
        } else {
            return $this->belongsTo(User::class, 'sender_id');
        }
    }
}
