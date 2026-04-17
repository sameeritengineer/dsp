<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function show(Request $request, $apiKey)
    {
        $client = Client::where('api_key', $apiKey)->firstOrFail();

        $faqs = $client->faqs;

        // Determine which theme to load based on client selection
        $theme = strtolower($client->theme ?? 'basic');
        $view = ($theme === 'premium') ? 'landing' : 'site';

        return view($view, [
            'client' => $client,
            'faqs' => $faqs,
        ]);
    }
}
