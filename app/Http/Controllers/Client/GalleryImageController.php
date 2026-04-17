<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GalleryImage;
use Illuminate\Support\Facades\Storage;

class GalleryImageController extends Controller
{
    public function index()
    {
        $client = auth()->user();
        $images = $client->galleryImages()->paginate(12);
        return view('client.gallery.index', compact('images'));
    }

    public function create()
    {
        return view('client.gallery.create');
    }

    public function store(Request $request)
    {
        $client = auth()->user();

        $validated = $request->validate([
            'image' => 'required|image|max:5120',
            'caption' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $path = $request->file('image')->store('gallery/' . $client->id, 'public');

        $image = GalleryImage::create([
            'client_id' => $client->id,
            'image' => $path,
            'caption' => $validated['caption'] ?? null,
            'order' => $validated['order'] ?? 0,
        ]);

        return redirect()->route('client.gallery.index')->with('success', 'Image uploaded.');
    }

    public function edit(GalleryImage $gallery)
    {
        $this->authorize('update', $gallery);
        return view('client.gallery.edit', ['image' => $gallery]);
    }

    public function update(Request $request, GalleryImage $gallery)
    {
        $this->authorize('update', $gallery);

        $validated = $request->validate([
            'image' => 'nullable|image|max:5120',
            'caption' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($gallery->image);
            $gallery->image = $request->file('image')->store('gallery/' . $gallery->client_id, 'public');
        }

        $gallery->caption = $validated['caption'] ?? $gallery->caption;
        $gallery->order = $validated['order'] ?? $gallery->order;
        $gallery->save();

        return redirect()->route('client.gallery.index')->with('success', 'Image updated.');
    }

    public function destroy(GalleryImage $gallery)
    {
        $this->authorize('delete', $gallery);
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();
        return back()->with('success', 'Image removed.');
    }
}
