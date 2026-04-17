<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'title',
        'description',
        'role',
        'image',
        'order',
        'active',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
