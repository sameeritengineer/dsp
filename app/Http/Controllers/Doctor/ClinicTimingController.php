<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\ClinicTiming;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClinicTimingController extends Controller
{
    /**
     * Show clinic timings
     */
    public function index()
    {
        $client = Auth::guard('client')->user();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        
        $timings = [];
        foreach ($days as $day) {
            $timings[$day] = $client->clinicTimings()->where('day', $day)->first() 
                ?? new ClinicTiming(['day' => $day, 'client_id' => $client->id]);
        }

        return view('doctor-admin.timings.index', compact('timings', 'days'));
    }

    /**
     * Update clinic timing
     */
    public function update(Request $request, $day)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'is_open' => 'boolean',
            'open_time' => 'required_if:is_open,true|date_format:H:i',
            'close_time' => 'required_if:is_open,true|date_format:H:i|after:open_time',
        ]);

        $validated['client_id'] = $client->id;
        $validated['day'] = $day;
        $validated['is_open'] = $request->has('is_open');

        ClinicTiming::updateOrCreate(
            ['client_id' => $client->id, 'day' => $day],
            $validated
        );

        return back()->with('success', "Timings updated for {$day}!");
    }
}
