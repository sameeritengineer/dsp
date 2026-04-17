<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'role',
        'bio',
        'image',
        'order',
        'active',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
