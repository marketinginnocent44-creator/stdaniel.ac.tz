<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffMessage extends Model
{
    protected $fillable = ['sender_id', 'receiver_id', 'subject', 'body', 'is_read'];

    public function sender()
    {
        return $this->belongsTo(Staff::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(Staff::class, 'receiver_id');
    }}
