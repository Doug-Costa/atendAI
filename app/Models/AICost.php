<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AICost extends Model
{
    use HasFactory;

    protected $fillable = [
        'professional_id',
        'conversation_id',
        'tokens_input',
        'tokens_output',
        'cost_usd',
    ];

    public function professional()
    {
        return $this->belongsTo(Professional::class);
    }
}
