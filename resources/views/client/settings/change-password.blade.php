@extends('client.layouts.app')

@section('title', 'Change Password')

@section('content')
    <div class="card" style="max-width: 500px;">
        <h2>Change Password</h2>

        <form action="{{ route('client.settings.update-password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input id="current_password" type="password" name="current_password" required>
                @error('current_password')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input id="new_password" type="password" name="new_password" required minlength="8">
                <p style="font-size: 12px; color: #666; margin-top: 5px;">Minimum 8 characters</p>
                @error('new_password')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password_confirmation">Confirm New Password</label>
                <input id="new_password_confirmation" type="password" name="new_password_confirmation" required>
                @error('new_password_confirmation')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="button">Update Password</button>
                <a href="{{ route('client.settings.edit') }}" class="button button-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
