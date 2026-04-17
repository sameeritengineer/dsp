<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChooseUsController extends Controller
{
    public function edit()
    {
        $client = Auth::guard('client')->user()->load('clientSetting');
        return view('client.choose-us.edit', compact('client'));
    }

    public function update(Request $request)
    {
        $client = Auth::guard('client')->user();

        $validated = $request->validate([
            'choose_us_heading' => 'nullable|string|max:255',
            'choose_us_description' => 'nullable|string|max:1000',
            'choose_us_items' => 'nullable|array',
            'choose_us_items.*.title' => 'nullable|string|max:255',
            'choose_us_items.*.description' => 'nullable|string|max:1000',
            'choose_us_image_0' => 'nullable|image|max:2048',
            'choose_us_image_1' => 'nullable|image|max:2048',
            'choose_us_image_2' => 'nullable|image|max:2048',
            'choose_us_image_3' => 'nullable|image|max:2048',
            'choose_us_image_4' => 'nullable|image|max:2048',
            'choose_us_image_5' => 'nullable|image|max:2048',
        ]);

        $existing = $client->clientSetting;
        $existingItems = $existing->choose_us_items ?? [];
        $newItems = [];

        for ($i = 0; $i < 6; $i++) {
            $title = $request->input("choose_us_items.$i.title");
            $description = $request->input("choose_us_items.$i.description");

            $existingImage = $existingItems[$i]['image'] ?? null;

            if ($request->has("remove_choose_us_image_$i") && $existingImage) {
                Storage::disk('public')->delete($existingImage);
                $existingImage = null;
            }

            if ($request->hasFile("choose_us_image_$i")) {
                if ($existingImage) {
                    Storage::disk('public')->delete($existingImage);
                }
                $path = $request->file("choose_us_image_$i")->store('client_settings/' . $client->id . '/choose_us', 'public');
                $existingImage = $path;
            }

            if ($title || $description || $existingImage) {
                $newItems[] = [
                    'title' => $title,
                    'description' => $description,
                    'image' => $existingImage,
                ];
            }
        }

        $settingFields = [];
        $settingFields['choose_us_items'] = !empty($newItems) ? $newItems : null;
        // Save heading and description
        $settingFields['choose_us_heading'] = $request->input('choose_us_heading');
        $settingFields['choose_us_description'] = $request->input('choose_us_description');

        if ($client->clientSetting) {
            $client->clientSetting->update($settingFields);
        } else {
            $client->clientSetting()->create($settingFields);
        }

        return redirect()->route('client.choose_us.edit')->with('success', 'Choose Us items updated.');
    }
}
