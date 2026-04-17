<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        $testimonials = $client->testimonials()->orderBy('order')->paginate(10);

        return view('client.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('client.testimonials.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'title' => 'required|string|max:2000',
            'description' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('client_testimonials/' . $client->id, 'public');
            $validated['image'] = $path;
        }

        $validated['client_id'] = $client->id;
        $validated['active'] = isset($validated['active']) ? (bool) $validated['active'] : true;

        $client->testimonials()->create($validated);

        return redirect()->route('client.testimonials.index')->with('success', 'Testimonial created successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        $client = Auth::guard('client')->user();

        if ($testimonial->client_id !== $client->id) {
            return redirect()->route('client.testimonials.index')->with('error', 'Unauthorized.');
        }

        return view('client.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $client = Auth::guard('client')->user();

        if ($testimonial->client_id !== $client->id) {
            return redirect()->route('client.testimonials.index')->with('error', 'Unauthorized.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:2000',
            'description' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($testimonial->image) {
                Storage::disk('public')->delete($testimonial->image);
            }
            $path = $request->file('image')->store('client_testimonials/' . $client->id, 'public');
            $validated['image'] = $path;
        }

        $validated['active'] = isset($validated['active']) ? (bool) $validated['active'] : true;

        $testimonial->update($validated);

        return redirect()->route('client.testimonials.index')->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $client = Auth::guard('client')->user();

        if ($testimonial->client_id !== $client->id) {
            return redirect()->route('client.testimonials.index')->with('error', 'Unauthorized.');
        }

        if ($testimonial->image) {
            Storage::disk('public')->delete($testimonial->image);
        }

        $testimonial->delete();

        return redirect()->route('client.testimonials.index')->with('success', 'Testimonial deleted successfully.');
    }
}
