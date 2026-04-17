<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'question',
        'answer',
    ];

    /**
     * Get the client that owns the FAQ.
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}