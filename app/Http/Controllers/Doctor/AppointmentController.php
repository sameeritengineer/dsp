<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /**
     * Show all appointments
     */
    public function index(Request $request)
    {
        $client = Auth::guard('client')->user();

        $from = $request->query('from_date');
        $to = $request->query('to_date');
        $status = $request->query('status');

        $query = $client->appointments()->orderBy('appointment_date', 'desc');

        // date range filtering: support from, to, or both
        if ($from && $to) {
            $query->whereDate('appointment_date', '>=', $from)
                  ->whereDate('appointment_date', '<=', $to);
        } elseif ($from) {
            $query->whereDate('appointment_date', '>=', $from);
        } elseif ($to) {
            $query->whereDate('appointment_date', '<=', $to);
        }

        if ($status && in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $appointments = $query->paginate(20)->appends($request->query());

        return view('doctor-admin.appointments.index', compact('appointments'));
    }

    /**
     * Show appointment details
     */
    public function show(Appointment $appointment)
    {
        $client = Auth::guard('client')->user();
        
        if ($appointment->client_id !== $client->id) {
            abort(403);
        }

        return view('doctor-admin.appointments.show', compact('appointment'));
    }

    /**
     * Update appointment status
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $client = Auth::guard('client')->user();
        
        if ($appointment->client_id !== $client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return back()->with('success', 'Appointment updated successfully!');
    }

    /**
     * Delete appointment
     */
    public function destroy(Appointment $appointment)
    {
        $client = Auth::guard('client')->user();
        
        if ($appointment->client_id !== $client->id) {
            abort(403);
        }

        $appointment->delete();

        return back()->with('success', 'Appointment deleted successfully!');
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableSlots($apiKey, $date)
    {
        $client = \App\Models\Client::where('api_key', $apiKey)->firstOrFail();
        $date = \Carbon\Carbon::parse($date)->startOfDay();
        $dayName = $date->format('l');

        // Get clinic timing for this day
        $timing = $client->clinicTimings()->where('day', $dayName)->first();

        if (!$timing || !$timing->is_open) {
            return response()->json(['slots' => [], 'message' => 'Clinic is closed on selected date']);
        }

        $slots = [];
        $current = $timing->open_time instanceof \Carbon\Carbon 
            ? $timing->open_time 
            : \Carbon\Carbon::createFromFormat('H:i:s', $timing->open_time);
        $end = $timing->close_time instanceof \Carbon\Carbon 
            ? $timing->close_time 
            : \Carbon\Carbon::createFromFormat('H:i:s', $timing->close_time);

        // Generate 30-minute slots with per-slot availability
        while ($current < $end) {
            $slotTime = $current->format('H:i');
            $slotDateTime = $date->copy()->setTimeFromTimeString($slotTime . ':00');

            // Check if slot is already booked
            $isBooked = $client->appointments()
                ->whereDate('appointment_date', $date->format('Y-m-d'))
                ->whereTime('appointment_time', $slotTime . ':00')
                ->where('status', '!=', 'cancelled')
                ->exists();

            $isPastSlot = $slotDateTime->lt(now());
            $isAvailable = !$isBooked && !$isPastSlot;

            $slots[] = [
                'time' => $slotTime,
                'label' => $current->format('h:i A'),
                'available' => $isAvailable,
            ];

            $current->addMinutes(30);
        }

        return response()->json(['slots' => $slots]);
    }
}
