@extends('admin.layouts.app')

@section('title', 'Edit Client')

@section('content')
    <div class="card">
        <h2>Edit Client</h2>

        <form action="{{ route('admin.clients.update', $client) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $client->name) }}" required>
            </div>

            <div class="form-group">
                <label for="business_name">Business Name</label>
                <input id="business_name" type="text" name="business_name" value="{{ old('business_name', $client->business_name) }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}">
            </div>

            <div class="form-group">
                <label for="niche">Niche</label>
                <select id="niche" name="niche">
                    <option value="">(optional) Choose a niche</option>
                    <option value="coaching" {{ old('niche', $client->niche) == 'coaching' ? 'selected' : '' }}>Coaching</option>
                    <option value="salon" {{ old('niche', $client->niche) == 'salon' ? 'selected' : '' }}>Salon</option>
                    <option value="gym" {{ old('niche', $client->niche) == 'gym' ? 'selected' : '' }}>Gym</option>
                    <option value="doctor" {{ old('niche', $client->niche) == 'doctor' ? 'selected' : '' }}>Doctor</option>
                </select>
                <p style="font-size:12px;color:#666;margin-top:6px;">Other website and profile settings are managed by the client admin.</p>
            </div>

            <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">
            <h3 style="margin-bottom: 20px; font-size: 18px; font-weight: 600;">Website Colors</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div class="form-group">
                    <label for="primary_color">Primary Color</label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input id="primary_color" type="color" name="primary_color" value="{{ old('primary_color', optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea') }}" style="width: 50px; height: 50px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer;">
                        <input type="text" id="primary_color_text" value="{{ old('primary_color', optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea') }}" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; flex: 1;">
                    </div>
                    <p style="font-size: 12px; color: #666; margin-top: 5px;">Used for gradients and accents</p>
                </div>

                <div class="form-group">
                    <label for="secondary_color">Secondary Color</label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input id="secondary_color" type="color" name="secondary_color" value="{{ old('secondary_color', optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2') }}" style="width: 50px; height: 50px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer;">
                        <input type="text" id="secondary_color_text" value="{{ old('secondary_color', optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2') }}" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; flex: 1;">
                    </div>
                    <p style="font-size: 12px; color: #666; margin-top: 5px;">Gradient endpoint color</p>
                </div>

                <div class="form-group">
                    <label for="button_color">Button Color</label>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input id="button_color" type="color" name="button_color" value="{{ old('button_color', optional($client->clientSetting)->button_color ?? $client->button_color ?? '#667eea') }}" style="width: 50px; height: 50px; border: 1px solid #ddd; border-radius: 6px; cursor: pointer;">
                        <input type="text" id="button_color_text" value="{{ old('button_color', optional($client->clientSetting)->button_color ?? $client->button_color ?? '#667eea') }}" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; flex: 1;">
                    </div>
                    <p style="font-size: 12px; color: #666; margin-top: 5px;">CTA button color</p>
                </div>
            </div>

            <div class="form-group" style="margin-top:20px;">
                <label for="theme">Theme</label>
                <select id="theme" name="theme">
                    <option value="">(optional) Choose a theme</option>
                    @php
                        $currentTheme = old('theme', optional($client->clientSetting)->theme ?? $client->theme);
                    @endphp
                    <option value="website2" {{ in_array($currentTheme, ['website2', 'premium'], true) ? 'selected' : '' }}>Template-1</option>
                    <option value="website3" {{ in_array($currentTheme, ['website3', 'premium3', 'signature'], true) ? 'selected' : '' }}>Template-2</option>
                    <option value="website4" {{ in_array($currentTheme, ['website4', 'ent', 'ent-clinic'], true) ? 'selected' : '' }}>Template-3</option>
                </select>
                <p style="font-size:12px;color:#666;margin-top:6px;">Select the active theme for this client's site.</p>
            </div>

            <div class="form-group">
                <label>API Key</label>
                <div class="tag">{{ $client->api_key }}</div>
            </div>

            <div class="form-group">
                <label>Website URL</label>
                <div style="background: #f3f4f6; padding: 10px 12px; border-radius: 10px; font-family: monospace; font-size: 14px; word-break: break-all;">
                    {{ url('site/' . $client->api_key) }}
                </div>
            </div>

            <button type="submit" class="button">Update Client</button>
        </form>

        <script>
            // Sync color picker and text input
            document.getElementById('primary_color').addEventListener('input', function() {
                document.getElementById('primary_color_text').value = this.value;
            });
            document.getElementById('primary_color_text').addEventListener('input', function() {
                document.getElementById('primary_color').value = this.value;
            });

            document.getElementById('secondary_color').addEventListener('input', function() {
                document.getElementById('secondary_color_text').value = this.value;
            });
            document.getElementById('secondary_color_text').addEventListener('input', function() {
                document.getElementById('secondary_color').value = this.value;
            });

            document.getElementById('button_color').addEventListener('input', function() {
                document.getElementById('button_color_text').value = this.value;
            });
            document.getElementById('button_color_text').addEventListener('input', function() {
                document.getElementById('button_color').value = this.value;
            });
        </script>
    </div>
@endsection
