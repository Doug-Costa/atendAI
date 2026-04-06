<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'professional_id',
        'scheduled_at',
        'duration_minutes',
        'status',
        'payment_status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }
}
