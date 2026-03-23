<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // This tells Laravel: "It is safe to save data into these specific columns"
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'priority',
    ];

    // This connects the Ticket to the User who created it
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}