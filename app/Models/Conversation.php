<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'message_id',
        'role',
        'content',
        'tokens_used',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
