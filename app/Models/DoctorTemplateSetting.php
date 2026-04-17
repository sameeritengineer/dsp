<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorTemplateSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'about_label',
        'about_heading',
        'services_label',
        'services_heading',
        'team_heading',
        'testimonials_label',
        'testimonials_heading',
        'timings_heading',
        'gallery_label',
        'gallery_heading',
        'faq_label',
        'faq_heading',
        'contact_label',
        'contact_heading',
        'appointment_label',
        'appointment_heading',
        'appointment_description',
        'appointment_point_1',
        'appointment_point_2',
        'appointment_point_3',
        'appointment_submit_text',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
