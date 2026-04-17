@extends('client.layouts.app')

@section('title', 'Add FAQ')

@section('content')
    <div class="card">
        <h2>Create New FAQ</h2>

        <form action="{{ route('client.faqs.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="question">Question</label>
                <input id="question" type="text" name="question" value="{{ old('question') }}" required maxlength="500" placeholder="e.g., What is the pricing?">
                @error('question')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" required placeholder="Provide a detailed answer..." style="min-height: 150px;">{{ old('answer') }}</textarea>
                @error('answer')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="button">Save FAQ</button>
                <a href="{{ route('client.faqs.index') }}" class="button button-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
