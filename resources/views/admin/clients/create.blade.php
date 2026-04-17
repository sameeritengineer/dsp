@extends('admin.layouts.app')

@section('title', 'Create Client')

@section('content')
    <div class="card">
        <h2>Create Client</h2>

        <form action="{{ route('admin.clients.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="business_name">Business Name</label>
                <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="niche">Niche</label>
                <select id="niche" name="niche">
                    <option value="">(optional) Choose a niche</option>
                    <option value="coaching" {{ old('niche') == 'coaching' ? 'selected' : '' }}>Coaching</option>
                    <option value="salon" {{ old('niche') == 'salon' ? 'selected' : '' }}>Salon</option>
                    <option value="gym" {{ old('niche') == 'gym' ? 'selected' : '' }}>Gym</option>
                    <option value="doctor" {{ old('niche') == 'doctor' ? 'selected' : '' }}>Doctor</option>
                </select>
                <p style="font-size:12px;color:#666;margin-top:6px;">All other details will be provided later by the client admin.</p>
            </div>

            <div class="form-group">
                <label for="theme">Theme</label>
                <select id="theme" name="theme">
                    <option value="">(optional) Choose a theme</option>
                    <option value="website2" {{ old('theme') == 'website2' || old('theme') == 'premium' ? 'selected' : '' }}>Template-1</option>
                    <option value="website3" {{ old('theme') == 'website3' || old('theme') == 'premium3' || old('theme') == 'signature' ? 'selected' : '' }}>Template-2</option>
                    <option value="website4" {{ old('theme') == 'website4' || old('theme') == 'ent' || old('theme') == 'ent-clinic' ? 'selected' : '' }}>Template-3</option>
                </select>
                <p style="font-size:12px;color:#666;margin-top:6px;">Select the initial site theme for this client.</p>
            </div>

            <button type="submit" class="button">Create Client</button>
        </form>
    </div>
@endsection
