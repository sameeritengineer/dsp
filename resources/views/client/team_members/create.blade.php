@extends('client.layouts.app')

@section('title', 'Create Team Member')

@section('content')
    <div class="card">
        <h2>Create Team Member</h2>

        <form method="POST" action="{{ route('client.team_members.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:12px;">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width:100%;">
            </div>
            <div style="margin-bottom:12px;">
                <label>Role</label>
                <input type="text" name="role" value="{{ old('role') }}" style="width:100%;">
            </div>
            <div style="margin-bottom:12px;">
                <label>Short Bio</label>
                <textarea name="bio" style="width:100%;height:120px;">{{ old('bio') }}</textarea>
            </div>
            <div style="margin-bottom:12px;">
                <label>Image (optional)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div style="margin-bottom:12px;">
                <label>Order</label>
                <input type="number" name="order" value="{{ old('order', 0) }}">
            </div>
            <div style="margin-bottom:12px;">
                <label><input type="checkbox" name="active" value="1" {{ old('active', 1) ? 'checked' : '' }}> Active</label>
            </div>
            <div>
                <button class="button">Create</button>
            </div>
        </form>
    </div>
@endsection
