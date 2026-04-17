<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class FaqController extends Controller
{
    public function index(Client $client)
    {
        $faqs = $client->faqs()->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.faqs.index', compact('client', 'faqs'));
    }

    public function create(Client $client)
    {
        return view('admin.faqs.create', compact('client'));
    }

    public function store(Request $request, Client $client)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:2000',
        ]);

        $client->faqs()->create($data);

        return Redirect::route('admin.clients.faqs.index', $client)->with('success', 'FAQ added successfully.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'required|string|max:2000',
        ]);

        $faq->update($data);

        return Redirect::route('admin.clients.faqs.index', $faq->client)->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $client = $faq->client;
        $faq->delete();

        return Redirect::route('admin.clients.faqs.index', $client)->with('success', 'FAQ deleted successfully.');
    }
}
