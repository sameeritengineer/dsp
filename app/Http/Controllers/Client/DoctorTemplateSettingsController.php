<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorTemplateSettingsController extends Controller
{
    public function edit()
    {
        $client = Auth::guard('client')->user()->load('doctorTemplateSetting');

        if ($client->niche !== 'doctor' && !$client->isAdmin()) {
            abort(403);
        }

        return view('client.doctor.template-settings.edit', compact('client'));
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        if ($client->niche !== 'doctor' && !$client->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'about_label' => 'nullable|string|max:255',
            'about_heading' => 'nullable|string|max:255',
            'services_label' => 'nullable|string|max:255',
            'services_heading' => 'nullable|string|max:255',
            'team_heading' => 'nullable|string|max:255',
            'testimonials_label' => 'nullable|string|max:255',
            'testimonials_heading' => 'nullable|string|max:255',
            'timings_heading' => 'nullable|string|max:255',
            'gallery_label' => 'nullable|string|max:255',
            'gallery_heading' => 'nullable|string|max:255',
            'faq_label' => 'nullable|string|max:255',
            'faq_heading' => 'nullable|string|max:255',
            'contact_label' => 'nullable|string|max:255',
            'contact_heading' => 'nullable|string|max:255',
            'appointment_label' => 'nullable|string|max:255',
            'appointment_heading' => 'nullable|string|max:255',
            'appointment_description' => 'nullable|string|max:1200',
            'appointment_point_1' => 'nullable|string|max:255',
            'appointment_point_2' => 'nullable|string|max:255',
            'appointment_point_3' => 'nullable|string|max:255',
            'appointment_submit_text' => 'nullable|string|max:100',
        ]);

        if ($client->doctorTemplateSetting) {
            $client->doctorTemplateSetting->update($validated);
        } else {
            $client->doctorTemplateSetting()->create($validated);
        }

        return redirect()->route('client.doctor.template-settings.edit')->with('success', 'Doctor template settings updated successfully.');
    }
}
