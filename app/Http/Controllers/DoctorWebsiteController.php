<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\DoctorProfile;
use App\Models\Appointment;
use App\Models\DoctorService;
use App\Models\ClinicTiming;
use Illuminate\Http\Request;

class DoctorWebsiteController extends Controller
{
    /**
     * Display the doctor's website
     */
    public function show($apiKey)
    {
        $client = Client::with(['clientSetting', 'doctorTemplateSetting'])->where('api_key', $apiKey)->firstOrFail();
        
        $doctorProfile = $client->doctorProfile;
        if (!$doctorProfile) {
            abort(404, 'Doctor profile not found');
        }

        $services = $client->services()->active()->get();
        $clinicTimings = $client->clinicTimings()->orderByRaw("FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')")->get();
        $faqs = $client->faqs()->get() ?? collect();
        // Fetch active testimonials (if any) ordered by `order` then created_at
        $testimonials = $client->testimonials()->where('active', true)->orderBy('order')->get()->take(6);
        // Fetch active team members
        $teamMembers = $client->teamMembers()->where('active', true)->orderBy('order')->get()->take(8);
        // Fetch gallery images
        $galleryImages = $client->galleryImages()->get();

        $theme = strtolower(optional($client->clientSetting)->theme ?? 'basic');

        if (in_array($theme, ['website4', 'ent', 'ent-clinic'], true)) {
            $view = 'doctor.website4';
        } elseif (in_array($theme, ['website3', 'premium3', 'signature'], true)) {
            $view = 'doctor.website3';
        } elseif (in_array($theme, ['website2', 'premium'], true)) {
            $view = 'doctor.website2';
        } else {
            $view = 'doctor.website';
        }

        return view($view, [
            'doctor' => $doctorProfile,
            'client' => $client,
            'services' => $services,
            'clinicTimings' => $clinicTimings,
            'testimonials' => $testimonials,
            'teamMembers' => $teamMembers,
            'galleryImages' => $galleryImages,
            'faqs' => $faqs,
        ]);
    }

    /**
     * Store a new appointment
     */
    public function storeAppointment(Request $request, $apiKey)
    {
        $client = Client::where('api_key', $apiKey)->firstOrFail();

        $validated = $request->validate([
            'patient_name' => 'required|string|max:255',
            'patient_phone' => 'required|string|max:20',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'email' => 'nullable|email',
            'notes' => 'nullable|string',
        ]);

        $appointmentDate = \Carbon\Carbon::parse($validated['appointment_date'])->startOfDay();
        $dayName = $appointmentDate->format('l');
        $timing = $client->clinicTimings()->where('day', $dayName)->first();

        if (!$timing || !$timing->is_open) {
            return back()->withErrors([
                'appointment_date' => 'Selected date is not available for appointments.',
            ])->withInput();
        }

        $openTime = $timing->open_time instanceof \Carbon\Carbon
            ? $timing->open_time->format('H:i')
            : \Carbon\Carbon::createFromFormat('H:i:s', $timing->open_time)->format('H:i');

        $closeTime = $timing->close_time instanceof \Carbon\Carbon
            ? $timing->close_time->format('H:i')
            : \Carbon\Carbon::createFromFormat('H:i:s', $timing->close_time)->format('H:i');

        $slotDateTime = \Carbon\Carbon::parse($appointmentDate->format('Y-m-d') . ' ' . $validated['appointment_time'] . ':00');
        $slotOpen = \Carbon\Carbon::parse($appointmentDate->format('Y-m-d') . ' ' . $openTime . ':00');
        $slotClose = \Carbon\Carbon::parse($appointmentDate->format('Y-m-d') . ' ' . $closeTime . ':00');

        if ($slotDateTime->lt(now())) {
            return back()->withErrors([
                'appointment_time' => 'Please select a future time slot.',
            ])->withInput();
        }

        if ($slotDateTime->lt($slotOpen) || $slotDateTime->gte($slotClose)) {
            return back()->withErrors([
                'appointment_time' => 'Selected time is outside clinic working hours.',
            ])->withInput();
        }

        if (((int) $slotDateTime->format('i')) % 30 !== 0) {
            return back()->withErrors([
                'appointment_time' => 'Please select a valid 30-minute slot.',
            ])->withInput();
        }

        $isBooked = $client->appointments()
            ->whereDate('appointment_date', $appointmentDate->format('Y-m-d'))
            ->whereTime('appointment_time', $validated['appointment_time'] . ':00')
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($isBooked) {
            return back()->withErrors([
                'appointment_time' => 'This slot is already booked. Please choose another slot.',
            ])->withInput();
        }

        $validated['client_id'] = $client->id;
        $validated['status'] = 'pending';

        Appointment::create($validated);

        return back()->with('success', 'Appointment requested successfully! We will confirm your appointment shortly.');
    }
}
