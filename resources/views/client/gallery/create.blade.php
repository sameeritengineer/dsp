@extends('layouts.client')

@section('content')
<div class="p-6">
    <h2 class="text-xl font-bold mb-4">Upload Gallery Image</h2>
    <form action="{{ route('client.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="block text-sm font-semibold">Image</label>
            <input type="file" name="image" required accept="image/*">
            @error('image')<div class="text-sm text-rose-600">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="block text-sm font-semibold">Caption</label>
            <input type="text" name="caption" value="{{ old('caption') }}" class="w-full rounded border px-3 py-2">
        </div>
        <div>
            <button class="btn-main rounded px-3 py-2 text-white">Upload</button>
        </div>
    </form>
</div>
@endsection
