@extends('client.layouts.app')

@section('title', 'Edit FAQ')

@section('content')
    <div class="card">
        <h2>Edit FAQ</h2>

        <form action="{{ route('client.faqs.update', $faq) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="question">Question</label>
                <input id="question" type="text" name="question" value="{{ old('question', $faq->question) }}" required maxlength="500">
                @error('question')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" required style="min-height: 150px;">{{ old('answer', $faq->answer) }}</textarea>
                @error('answer')
                    <div style="color: #dc2626; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="button">Update FAQ</button>
                <a href="{{ route('client.faqs.index') }}" class="button button-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
