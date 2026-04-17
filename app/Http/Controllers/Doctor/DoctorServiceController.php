<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorServiceController extends Controller
{
    /**
     * Show all services
     */
    public function index()
    {
        $client = Auth::guard('client')->user();
        $services = $client->services()->orderBy('sort_order')->get();

        return view('doctor-admin.services.index', compact('services'));
    }

    /**
     * Show create service form
     */
    public function create()
    {
        return view('doctor-admin.services.create');
    }

    /**
     * Store a new service
     */
    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        // ensure is_active is explicitly set
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // convert price from rupees to cents (DB stores integer cents)
        if (isset($validated['price']) && $validated['price'] !== null && $validated['price'] !== '') {
            $validated['price'] = (int) round($validated['price'] * 100);
        } else {
            $validated['price'] = null;
        }

        // ensure duration stored as integer minutes
        if (isset($validated['duration']) && $validated['duration'] !== null && $validated['duration'] !== '') {
            $validated['duration'] = (int) round($validated['duration']);
        } else {
            $validated['duration'] = null;
        }

        $validated['client_id'] = $client->id;
        $validated['sort_order'] = DoctorService::where('client_id', $client->id)->max('sort_order') + 1;

        DoctorService::create($validated);

        return redirect()->route('client.doctor.services.index')->with('success', 'Service added successfully!');
    }

    /**
     * Show edit service form
     */
    public function edit(DoctorService $service)
    {
        $client = Auth::guard('client')->user();
        
        if ($service->client_id !== $client->id) {
            abort(403);
        }

        return view('doctor-admin.services.edit', compact('service'));
    }

    /**
     * Update service
     */
    public function update(Request $request, DoctorService $service)
    {
        $client = Auth::guard('client')->user();
        
        if ($service->client_id !== $client->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'duration' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        // ensure is_active is explicitly set
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // convert price from rupees to cents (DB stores integer cents)
        if (isset($validated['price']) && $validated['price'] !== null && $validated['price'] !== '') {
            $validated['price'] = (int) round($validated['price'] * 100);
        } else {
            $validated['price'] = null;
        }

        // ensure duration stored as integer minutes
        if (isset($validated['duration']) && $validated['duration'] !== null && $validated['duration'] !== '') {
            $validated['duration'] = (int) round($validated['duration']);
        } else {
            $validated['duration'] = null;
        }

        $service->update($validated);

        return redirect()->route('client.doctor.services.index')->with('success', 'Service updated successfully!');
    }

    /**
     * Delete service
     */
    public function destroy(DoctorService $service)
    {
        $client = Auth::guard('client')->user();
        
        if ($service->client_id !== $client->id) {
            abort(403);
        }

        $service->delete();

        return redirect()->route('client.doctor.services.index')->with('success', 'Service deleted successfully!');
    }
}
