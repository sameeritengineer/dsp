<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FaqController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        $faqs = $client->faqs()->paginate(10);

        return view('client.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('client.faqs.create');
    }

    public function store(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:2000',
        ]);

        $client->faqs()->create($validated);

        return redirect()->route('client.faqs.index')->with('success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq)
    {
        $client = Auth::guard('client')->user();

        if ($faq->client_id !== $client->id) {
            return redirect()->route('client.faqs.index')->with('error', 'Unauthorized.');
        }

        return view('client.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $client = Auth::guard('client')->user();

        if ($faq->client_id !== $client->id) {
            return redirect()->route('client.faqs.index')->with('error', 'Unauthorized.');
        }

        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:2000',
        ]);

        $faq->update($validated);

        return redirect()->route('client.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $client = Auth::guard('client')->user();

        if ($faq->client_id !== $client->id) {
            return redirect()->route('client.faqs.index')->with('error', 'Unauthorized.');
        }

        $faq->delete();

        return redirect()->route('client.faqs.index')->with('success', 'FAQ deleted successfully.');
    }
}
