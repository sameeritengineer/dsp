@extends('client.layouts.app')

@section('title', 'Edit Team Member')

@section('content')
    <div class="space-y-4">
        <h2 class="text-xl font-bold">Edit Team Member</h2>

        <form action="{{ route('client.team_members.update', $member) }}" method="POST" enctype="multipart/form-data" class="mt-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block">Name</label>
                <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="block">Role</label>
                <input type="text" name="role" value="{{ old('role', $member->role) }}" class="w-full rounded border px-3 py-2">
            </div>
            <div>
                <label class="block">Bio</label>
                <textarea name="bio" class="w-full rounded border px-3 py-2">{{ old('bio', $member->bio) }}</textarea>
            </div>
            <div>
                <label class="block">Image (optional)</label>
                @if($member->image)
                    <div class="mb-2"><img src="{{ asset('storage/' . $member->image) }}" style="height:80px;border-radius:8px"></div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>
            <div>
                <label class="block">Order</label>
                <input type="number" name="order" value="{{ old('order', $member->order) }}">
            </div>
            <div>
                <label><input type="checkbox" name="active" value="1" {{ old('active', $member->active) ? 'checked' : '' }}> Active</label>
            </div>
            <div>
                <button class="rounded bg-blue-600 px-4 py-2 text-white">Update</button>
            </div>
        </form>
    </div>

@endsection
