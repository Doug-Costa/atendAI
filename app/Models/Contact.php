<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'name',
        'phone',
        'wa_jid',
        'status',
        'sessions_count',
        'last_appointment_at',
        'next_appointment_at',
        'flags',
    ];

    protected $casts = [
        'flags' => 'array',
        'last_appointment_at' => 'datetime',
        'next_appointment_at' => 'datetime',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
