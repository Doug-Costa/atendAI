<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professional extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialty',
        'description',
        'services_offered',
        'services_not_offered',
        'pricing_info',
        'location_info',
        'ai_personality',
    ];

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function availabilitySlots()
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function aiCosts()
    {
        return $this->hasMany(AICost::class);
    }
}
