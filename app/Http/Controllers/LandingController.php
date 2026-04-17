<?php

namespace App\Http\Controllers;

use App\Models\Client;

class LandingController extends Controller
{
    public function show($apiKey)
    {
        $client = Client::where('api_key', $apiKey)->firstOrFail();
        $faqs = $client->faqs()->get();

        // Load premium theme (landing.blade.php)
        return view('landing', compact('client', 'faqs'));
    }
}
