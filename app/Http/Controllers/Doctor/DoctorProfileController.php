<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorProfile;
use App\Models\DoctorService;
use App\Models\ClinicTiming;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DoctorProfileController extends Controller
{
    /**
     * Show doctor profile edit form
     */
    public function edit()
    {
        $client = Auth::guard('client')->user();
        $profile = $client->doctorProfile;

        if (!$profile) {
            $profile = new DoctorProfile();
            $profile->client_id = $client->id;
        }

        return view('doctor-admin.profile.edit', compact('profile', 'client'));
    }

    /**
     * Update doctor profile
     */
    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'doctor_name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'experience' => 'required|integer|min:0|max:100',
            'qualification' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'clinic_name' => 'required|string|max:255',
            'about' => 'nullable|string|max:3000',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $profile = $client->doctorProfile ?? new DoctorProfile();
        
        $profileData = [
            'client_id' => $client->id,
            'doctor_name' => $validated['doctor_name'],
            'specialization' => $validated['specialization'],
            'experience' => $validated['experience'],
            'qualification' => $validated['qualification'],
            'bio' => $validated['bio'] ?? null,
            'clinic_name' => $validated['clinic_name'],
            'about' => $validated['about'] ?? null,
        ];

        if ($request->hasFile('profile_image')) {
            // Delete old image if exists (public disk)
            if ($profile->profile_image && Storage::disk('public')->exists($profile->profile_image)) {
                Storage::disk('public')->delete($profile->profile_image);
            }
            $profileData['profile_image'] = $request->file('profile_image')->store('doctor-profiles', 'public');
        }

        // Handle explicit removal checkbox
        if ($request->has('remove_profile_image') && $profile->profile_image) {
            if (Storage::disk('public')->exists($profile->profile_image)) {
                Storage::disk('public')->delete($profile->profile_image);
            }
            $profileData['profile_image'] = null;
        }

        $profile->fill($profileData)->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
