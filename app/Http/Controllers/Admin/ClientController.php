<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('name')->paginate(12);

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $basicRules = [
            // Minimal fields for admin-created clients. All other details should be filled by client admin.
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:clients,email',
            'niche' => 'nullable|in:coaching,salon,gym,doctor',
        ];

        $settingsKeys = [
            'tagline', 'whatsapp_number', 'phone', 'address',
            'hero_title', 'hero_subtitle', 'cta_text',
            'primary_color', 'secondary_color', 'button_color', 'theme'
        ];

        $settingsRules = [
            'tagline' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
            'cta_text' => 'nullable|string|max:255',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'button_color' => 'nullable|string|max:20',
            'theme' => 'nullable|string|max:100',
        ];

        $validated = $request->validate(array_merge($basicRules, $settingsRules));

        $clientData = Arr::only($validated, ['name', 'business_name', 'email', 'niche']);

        $clientData['api_key'] = $this->generateUniqueApiKey();
        $clientData['password'] = Hash::make('password');

        $client = Client::create($clientData);

        // Persist any extended settings if provided
        $settings = Arr::only($validated, $settingsKeys);
        if ($settings && count(array_filter($settings, fn($v) => !is_null($v) && $v !== '')) > 0) {
            $client->clientSetting()->create($settings);
        }

        return Redirect::route('admin.clients.index')->with('success', 'Client created successfully.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $basicRules = [
            // Admin may only update minimal client fields here.
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:clients,email,' . ($client->id ?? 'NULL'),
            'niche' => 'nullable|in:coaching,salon,gym,doctor',
        ];

        $settingsKeys = [
            'tagline', 'whatsapp_number', 'phone', 'address',
            'hero_title', 'hero_subtitle', 'cta_text',
            'primary_color', 'secondary_color', 'button_color', 'theme'
        ];

        $settingsRules = [
            'tagline' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
            'cta_text' => 'nullable|string|max:255',
            'primary_color' => 'nullable|string|max:20',
            'secondary_color' => 'nullable|string|max:20',
            'button_color' => 'nullable|string|max:20',
            'theme' => 'nullable|string|max:100',
        ];

        $validated = $request->validate(array_merge($basicRules, $settingsRules));

        $clientData = Arr::only($validated, ['name', 'business_name', 'email', 'niche']);

        $client->update($clientData);

        // Persist extended settings (create or update)
        $settings = Arr::only($validated, $settingsKeys);
        if ($client->clientSetting) {
            $client->clientSetting()->update($settings);
        } else {
            if ($settings && count(array_filter($settings, fn($v) => !is_null($v) && $v !== '')) > 0) {
                $client->clientSetting()->create($settings);
            }
        }

        return Redirect::route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return Redirect::route('admin.clients.index')->with('success', 'Client deleted successfully.');
    }

    private function generateUniqueApiKey(): string
    {
        do {
            $key = Str::upper(Str::random(32));
        } while (Client::where('api_key', $key)->exists());

        return $key;
    }
}
