<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientSetting extends Model
{
    use HasFactory;

    protected $table = 'client_settings';

    protected $fillable = [
        'client_id',
        'tagline',
        'whatsapp_number',
        'phone',
        'address',
        'clinic_email',
        'hero_title',
        'hero_subtitle',
        'cta_text',
        'consult_title',
        'consult_text',
        'choose_us_items',
        'choose_us_heading',
        'choose_us_title',
        'choose_us_description',
        'consult_image_1',
        'consult_image_2',
        'logo_header',
        'logo_footer',
        'primary_color',
        'secondary_color',
        'button_color',
        'theme',
    ];

    protected $casts = [
        'choose_us_items' => 'array',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
