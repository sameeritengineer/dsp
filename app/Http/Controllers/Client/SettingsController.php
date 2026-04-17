<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;

class SettingsController extends Controller
{
    public function edit()
    {
        $client = Auth::guard('client')->user()->load('clientSetting');
        return view('client.settings.edit', compact('client'));
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:25',
            'whatsapp_number' => 'nullable|string|max:25',
            'address' => 'nullable|string|max:500',
            'tagline' => 'nullable|string|max:255',
            'consult_title' => 'nullable|string|max:255',
            'consult_text' => 'nullable|string|max:1000',
            'consult_image_1' => 'nullable|image|max:2048',
            'consult_image_2' => 'nullable|image|max:2048',
            'logo_header' => 'nullable|image|max:2048',
            'logo_footer' => 'nullable|image|max:2048',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'cta_text' => 'nullable|string|max:100',
            'primary_color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'secondary_color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
            'button_color' => 'nullable|string|regex:/^#[0-9A-F]{6}$/i',
        ]);

        // Separate client main fields and extended settings
        $clientFields = Arr::only($validated, ['name', 'business_name', 'email']);
        $settingFields = Arr::except($validated, ['name', 'business_name', 'email']);

        // Handle removals first
        $existing = $client->clientSetting;
        if ($request->has('remove_consult_image_1') && $existing && $existing->consult_image_1) {
            Storage::disk('public')->delete($existing->consult_image_1);
            $settingFields['consult_image_1'] = null;
        }
        if ($request->has('remove_consult_image_2') && $existing && $existing->consult_image_2) {
            Storage::disk('public')->delete($existing->consult_image_2);
            $settingFields['consult_image_2'] = null;
        }
        if ($request->has('remove_logo_header') && $existing && $existing->logo_header) {
            Storage::disk('public')->delete($existing->logo_header);
            $settingFields['logo_header'] = null;
        }
        if ($request->has('remove_logo_footer') && $existing && $existing->logo_footer) {
            Storage::disk('public')->delete($existing->logo_footer);
            $settingFields['logo_footer'] = null;
        }

        // Handle image uploads; delete previous file if replacing
        if ($request->hasFile('consult_image_1')) {
            if ($existing && $existing->consult_image_1) {
                Storage::disk('public')->delete($existing->consult_image_1);
            }
            $path1 = $request->file('consult_image_1')->store('client_settings/' . $client->id, 'public');
            $settingFields['consult_image_1'] = $path1;
        }
        if ($request->hasFile('consult_image_2')) {
            if ($existing && $existing->consult_image_2) {
                Storage::disk('public')->delete($existing->consult_image_2);
            }
            $path2 = $request->file('consult_image_2')->store('client_settings/' . $client->id, 'public');
            $settingFields['consult_image_2'] = $path2;
        }
        if ($request->hasFile('logo_header')) {
            if ($existing && $existing->logo_header) {
                Storage::disk('public')->delete($existing->logo_header);
            }
            $logo1 = $request->file('logo_header')->store('client_settings/' . $client->id, 'public');
            $settingFields['logo_header'] = $logo1;
        }
        if ($request->hasFile('logo_footer')) {
            if ($existing && $existing->logo_footer) {
                Storage::disk('public')->delete($existing->logo_footer);
            }
            $logo2 = $request->file('logo_footer')->store('client_settings/' . $client->id, 'public');
            $settingFields['logo_footer'] = $logo2;
        }

        // choose-us items are managed via separate Choose Us section

        if (!empty($clientFields)) {
            $client->update($clientFields);
        }

        if (!empty($settingFields)) {
            if ($client->clientSetting) {
                $client->clientSetting->update($settingFields);
            } else {
                $client->clientSetting()->create($settingFields);
            }
        }

        return redirect()->route('client.settings.edit')->with('success', 'Settings updated successfully.');
    }

    public function showChangePassword()
    {
        return view('client.settings.change-password');
    }

    public function updatePassword(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $client->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $client->update(['password' => Hash::make($validated['new_password'])]);

        return redirect()->route('client.settings.edit')->with('success', 'Password changed successfully.');
    }
}
