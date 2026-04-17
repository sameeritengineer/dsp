@extends('client.layouts.app')

@section('title', 'Settings')

@section('content')
    <form action="{{ route('client.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
            <!-- Profile Information Card -->
            <div class="card">
                <h2>Profile Information</h2>

                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $client->name) }}" required>
                        @error('name')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="business_name">Business Name</label>
                        <input id="business_name" type="text" name="business_name" value="{{ old('business_name', $client->business_name) }}">
                        @error('business_name')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}">
                        @error('email')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="whatsapp_number">WhatsApp Number</label>
                        <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', optional($client->clientSetting)->whatsapp_number ?? $client->whatsapp_number) }}">
                        @error('whatsapp_number')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', optional($client->clientSetting)->phone ?? $client->phone) }}">
                        @error('phone')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input id="address" type="text" name="address" value="{{ old('address', optional($client->clientSetting)->address ?? $client->address) }}">
                        @error('address')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="hero_title">Hero Title</label>
                        <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', optional($client->clientSetting)->hero_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="hero_subtitle">Hero Subtitle</label>
                        <input id="hero_subtitle" type="text" name="hero_subtitle" value="{{ old('hero_subtitle', optional($client->clientSetting)->hero_subtitle) }}">
                    </div>

                    <div class="form-group">
                        <label for="cta_text">CTA Button Text</label>
                        <input id="cta_text" type="text" name="cta_text" value="{{ old('cta_text', optional($client->clientSetting)->cta_text) }}">
                    </div>

                    <div class="form-group">
                        <label for="tagline">Tagline</label>
                        <input id="tagline" type="text" name="tagline" value="{{ old('tagline', optional($client->clientSetting)->tagline) }}" placeholder="e.g., Premium fitness training">
                        @error('tagline')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="consult_title">Consult Format Title</label>
                        <input id="consult_title" type="text" name="consult_title" value="{{ old('consult_title', optional($client->clientSetting)->consult_title ?? 'Consult Format') }}">
                        @error('consult_title')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="consult_text">Consult Format Text</label>
                        <input id="consult_text" type="text" name="consult_text" value="{{ old('consult_text', optional($client->clientSetting)->consult_text ?? 'Primary and Follow-up') }}">
                        @error('consult_text')
                            <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Website Colors Card -->
            <div class="card">
                <h2>Website Colors</h2>

                    <div class="form-group">
                    <label for="primary_color">Primary Color</label>
                    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 8px;">
                        <input id="primary_color" type="color" name="primary_color" value="{{ old('primary_color', optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea') }}" style="width: 60px; height: 60px; border: 2px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="text" id="primary_color_text" value="{{ old('primary_color', optional($client->clientSetting)->primary_color ?? $client->primary_color ?? '#667eea') }}" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; flex: 1; font-size: 14px;">
                    </div>
                    <p style="font-size: 12px; color: #666;">Used for gradients and accents</p>
                    @error('primary_color')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="secondary_color">Secondary Color</label>
                    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 8px;">
                        <input id="secondary_color" type="color" name="secondary_color" value="{{ old('secondary_color', optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2') }}" style="width: 60px; height: 60px; border: 2px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="text" id="secondary_color_text" value="{{ old('secondary_color', optional($client->clientSetting)->secondary_color ?? $client->secondary_color ?? '#764ba2') }}" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; flex: 1; font-size: 14px;">
                    </div>
                    <p style="font-size: 12px; color: #666;">Gradient endpoint color</p>
                    @error('secondary_color')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="button_color">Button Color</label>
                    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 8px;">
                        <input id="button_color" type="color" name="button_color" value="{{ old('button_color', optional($client->clientSetting)->button_color ?? $client->button_color ?? '#667eea') }}" style="width: 60px; height: 60px; border: 2px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="text" id="button_color_text" value="{{ old('button_color', optional($client->clientSetting)->button_color ?? $client->button_color ?? '#667eea') }}" style="padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; flex: 1; font-size: 14px;">
                    </div>
                    <p style="font-size: 12px; color: #666;">CTA button color</p>
                    @error('button_color')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <!-- Account Information Card -->
            <div class="card">
                <h2>Account Information</h2>

                <div class="form-group">
                    <label>Email</label>
                    <div style="padding: 10px 12px; background: #f3f4f6; border-radius: 6px; color: #666;">
                        {{ $client->email }}
                    </div>
                </div>

                <div class="form-group">
                    <label>API Key</label>
                    <div style="padding: 10px 12px; background: #f3f4f6; border-radius: 6px; font-family: monospace; font-size: 12px; word-break: break-all; color: #667eea; font-weight: 600;">
                        {{ $client->api_key }}
                    </div>
                    <p style="font-size: 12px; color: #666; margin-top: 8px;">Use this key in your website's chatbot widget script tag.</p>
                </div>

                <div class="form-group">
                    <label>Website URL</label>
                    <div style="padding: 10px 12px; background: #f3f4f6; border-radius: 6px; font-size: 12px; word-break: break-all; color: #667eea; font-weight: 600;">
                        <a href="{{ url('site/' . $client->api_key) }}" target="_blank" style="color: #667eea; text-decoration: none;">
                            {{ url('site/' . $client->api_key) }}
                        </a>
                    </div>
                </div>

                <div style="margin-top: 20px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
                    <a href="{{ route('client.settings.change-password') }}" class="button button-secondary">Change Password</a>
                </div>
            </div>

            <!-- Preview Colors Card -->
            <div class="card">
                <h2>Preview Your Colors</h2>
                <p style="color: #666; margin-bottom: 16px; font-size: 14px;">This is how your buttons and accents will look:</p>
                
                <div style="display: flex; gap: 12px; flex-direction: column;">
                    <button type="button" style="padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; color: white; cursor: default;" id="preview_btn">
                        Preview Button
                    </button>
                    
                    <div style="height: 120px; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" id="preview_gradient"></div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px;">
                        <div style="height: 60px; border-radius: 8px; background-color: #667eea;" id="preview_primary_box"></div>
                        <div style="height: 60px; border-radius: 8px; background-color: #764ba2;" id="preview_secondary_box"></div>
                        <div style="height: 60px; border-radius: 8px; background-color: #667eea;" id="preview_button_box"></div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <h2>Website Images</h2>
                <div class="form-group">
                    <label for="consult_image_1">Feature Image 1 (recommended 600x400)</label>
                    <input id="consult_image_1" type="file" name="consult_image_1" accept="image/*">
                    @if(optional($client->clientSetting)->consult_image_1)
                        <div style="margin-top:8px; display:flex; gap:12px; align-items:center;">
                            <img src="{{ asset('storage/' . optional($client->clientSetting)->consult_image_1) }}" alt="Feature image 1" style="max-width:180px; border-radius:6px; border:1px solid #e5e7eb;">
                            <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remove_consult_image_1" value="1"> Remove</label>
                        </div>
                    @endif
                    @error('consult_image_1')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="consult_image_2">Feature Image 2 (recommended 600x400)</label>
                    <input id="consult_image_2" type="file" name="consult_image_2" accept="image/*">
                    @if(optional($client->clientSetting)->consult_image_2)
                        <div style="margin-top:8px; display:flex; gap:12px; align-items:center;">
                            <img src="{{ asset('storage/' . optional($client->clientSetting)->consult_image_2) }}" alt="Feature image 2" style="max-width:180px; border-radius:6px; border:1px solid #e5e7eb;">
                            <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remove_consult_image_2" value="1"> Remove</label>
                        </div>
                    @endif
                    @error('consult_image_2')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="logo_header">Header Logo (recommended 180x60)</label>
                    <input id="logo_header" type="file" name="logo_header" accept="image/*">
                    @if(optional($client->clientSetting)->logo_header)
                        <div style="margin-top:8px; display:flex; gap:12px; align-items:center;">
                            <img src="{{ asset('storage/' . optional($client->clientSetting)->logo_header) }}" alt="Header logo" style="max-width:180px; border-radius:6px; border:1px solid #e5e7eb;">
                            <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remove_logo_header" value="1"> Remove</label>
                        </div>
                    @endif
                    @error('logo_header')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="logo_footer">Footer Logo (recommended 140x40)</label>
                    <input id="logo_footer" type="file" name="logo_footer" accept="image/*">
                    @if(optional($client->clientSetting)->logo_footer)
                        <div style="margin-top:8px; display:flex; gap:12px; align-items:center;">
                            <img src="{{ asset('storage/' . optional($client->clientSetting)->logo_footer) }}" alt="Footer logo" style="max-width:140px; border-radius:6px; border:1px solid #e5e7eb;">
                            <label style="display:flex;align-items:center;gap:8px"><input type="checkbox" name="remove_logo_footer" value="1"> Remove</label>
                        </div>
                    @endif
                    @error('logo_footer')
                        <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

        </div>

        <!-- Submit Button -->
        <div style="margin-top: 32px; padding: 24px; text-align: center; background: #f9fafb; border-radius: 8px;">
            <button type="submit" class="button" style="padding: 14px 48px; font-size: 16px; font-weight: 600;">Save All Changes</button>
        </div>
    </form>

    <script>
        // Sync color picker and text input for primary color
        document.getElementById('primary_color').addEventListener('input', function() {
            document.getElementById('primary_color_text').value = this.value;
            updatePreview();
        });
        document.getElementById('primary_color_text').addEventListener('input', function() {
            document.getElementById('primary_color').value = this.value;
            updatePreview();
        });

        // Sync color picker and text input for secondary color
        document.getElementById('secondary_color').addEventListener('input', function() {
            document.getElementById('secondary_color_text').value = this.value;
            updatePreview();
        });
        document.getElementById('secondary_color_text').addEventListener('input', function() {
            document.getElementById('secondary_color').value = this.value;
            updatePreview();
        });

        // Sync color picker and text input for button color
        document.getElementById('button_color').addEventListener('input', function() {
            document.getElementById('button_color_text').value = this.value;
            updatePreview();
        });
        document.getElementById('button_color_text').addEventListener('input', function() {
            document.getElementById('button_color').value = this.value;
            updatePreview();
        });

        // Update preview colors
        function updatePreview() {
            const primary = document.getElementById('primary_color_text').value || '#667eea';
            const secondary = document.getElementById('secondary_color_text').value || '#764ba2';
            const button = document.getElementById('button_color_text').value || '#667eea';
            
            document.getElementById('preview_btn').style.backgroundColor = button;
            document.getElementById('preview_gradient').style.background = `linear-gradient(135deg, ${primary} 0%, ${secondary} 100%)`;
            document.getElementById('preview_primary_box').style.backgroundColor = primary;
            document.getElementById('preview_secondary_box').style.backgroundColor = secondary;
            document.getElementById('preview_button_box').style.backgroundColor = button;
        }

        // Initialize preview on page load
        updatePreview();
    </script>
@endsection
