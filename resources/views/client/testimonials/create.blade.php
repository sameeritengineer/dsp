
@extends('client.layouts.app')

@section('title', 'Create Testimonial')

@section('content')
    <div class="card">
        <h2>Create Testimonial</h2>

        <form method="POST" action="{{ route('client.testimonials.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom: 12px;">
                <label>Quote</label>
                <textarea name="title" required style="width:100%;height:120px;">{{ old('title') }}</textarea>
            </div>
            <div style="margin-bottom: 12px;">
                <label>Author</label>
                <input type="text" name="description" value="{{ old('description') }}" style="width:100%;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Role</label>
                <input type="text" name="role" value="{{ old('role') }}" style="width:100%;">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Image (optional)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div style="margin-bottom: 12px;">
                <label>Order</label>
                <input type="number" name="order" value="{{ old('order', 0) }}">
            </div>
            <div style="margin-bottom: 12px;">
                <label><input type="checkbox" name="active" value="1" checked> Active</label>
            </div>
            <div>
                <button class="button">Create</button>
            </div>
        </form>
    </div>
@endsection
