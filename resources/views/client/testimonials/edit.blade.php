
@extends('client.layouts.app')

@section('title', 'Edit Testimonial')

@section('content')
    <div class="card">
        <h2>Edit Testimonial</h2>

        <form method="POST" action="{{ route('client.testimonials.update', $testimonial) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 12px;">
                <label>Quote</label>
                <textarea name="title" required style="width:100%;height:120px;">{{ old('title', $testimonial->title) }}</textarea>
            </div>
            <div style="margin-bottom: 12px;">
                <label>Author</label>
                <input type="text" name="description" value="{{ old('description', $testimonial->description) }}" style="width:100%;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Role</label>
                <input type="text" name="role" value="{{ old('role', $testimonial->role) }}" style="width:100%;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Image (optional)</label>
                @if($testimonial->image)
                    <div style="margin-bottom:8px;"><img src="{{ asset('storage/' . $testimonial->image) }}" alt="img" style="height:60px;border-radius:6px;"></div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Order</label>
                <input type="number" name="order" value="{{ old('order', $testimonial->order) }}">
            </div>
            <div style="margin-bottom: 12px;">
                <label><input type="checkbox" name="active" value="1" {{ $testimonial->active ? 'checked' : '' }}> Active</label>
            </div>
            <div>
                <button class="button">Save</button>
            </div>
        </form>
    </div>
@endsection
