@extends('client.layouts.app')

@section('content')
@php $service = $service ?? null; @endphp
<div style="max-width:1100px;margin:0 auto;padding:28px 20px;">
    <div style="display:flex;gap:24px;align-items:flex-start;margin-bottom:18px;">
        <div style="flex:1;">
            <h1 style="font-size:28px;font-weight:700;margin-bottom:6px;color:#0f172a;">@if (isset($service)) Edit Service @else Add New Service @endif</h1>
            <p style="color:#475569;margin-bottom:8px;">Create or update services offered by your clinic. These are displayed on your public website.</p>
        </div>
    </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
                <strong>Please fix the following errors:</strong>
                <ul class="mt-2 ml-4 list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

            @if (isset($service))
                <form action="{{ route('client.doctor.services.update', $service) }}" method="POST" class="" style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,0.06);">
            @else
                <form action="{{ route('client.doctor.services.store') }}" method="POST" class="" style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,0.06);">
            @endif
            @csrf
            @if (isset($service))
                @method('PUT')
            @endif

            <!-- Title -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Service Title *</label>
                <input type="text" name="title" required 
                    value="{{ old('title', optional($service)->title ?? '') }} " 
                    placeholder="e.g., General Checkup, Root Canal Treatment"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="4" 
                    placeholder="Brief description of the service"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', optional($service)->description ?? '') }}</textarea>
            </div>

            <!-- Icon removed per request -->

            <!-- Price -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Price (in ₹)</label>
                <input type="number" name="price" min="0" step="any"
                    value="{{ old('price', optional($service)->price ? optional($service)->price / 100 : '') }} " 
                    placeholder="e.g., 5000"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-xs text-gray-500 mt-1">Leave empty if you prefer to quote on consultation</p>
            </div>

            <!-- Duration -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (in minutes)</label>
                <input type="number" name="duration" min="0" step="any"
                    value="{{ old('duration', optional($service)->duration ?? '') }} " 
                    placeholder="e.g., 30, 45, 60"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Active Status -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', optional($service)->is_active ?? true) ? 'checked' : '' }}
                        class="rounded border-gray-300">
                    <span class="ml-2 text-sm font-medium text-gray-700">Show this service on website</span>
                </label>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:18px;">
                <a href="{{ route('client.dashboard') }}" style="padding:10px 16px;border-radius:10px;background:#eef2f7;color:#334155;text-decoration:none;">Cancel</a>
                <button type="submit" style="padding:10px 16px;border-radius:10px;background:linear-gradient(90deg,#667eea,#764ba2);color:#fff;border:none;box-shadow:0 8px 24px rgba(102,126,234,0.18);">@if(isset($service)) Update Service @else Add Service @endif</button>
            </div>
        </form>
    </div>
</div>
@endsection
