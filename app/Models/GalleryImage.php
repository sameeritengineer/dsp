<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'image',
        'caption',
        'order',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
