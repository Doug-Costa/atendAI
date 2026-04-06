<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'contact_id',
        'appointment_id',
        'amount',
        'status',
        'type',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
