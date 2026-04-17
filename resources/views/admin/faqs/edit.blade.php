@extends('admin.layouts.app')

@section('title', 'Edit FAQ')

@section('content')
    <div class="card">
        <h2>Edit FAQ</h2>

        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="question">Question</label>
                <textarea id="question" name="question" required>{{ old('question', $faq->question) }}</textarea>
            </div>

            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" required>{{ old('answer', $faq->answer) }}</textarea>
            </div>

            <button type="submit" class="button">Update FAQ</button>
        </form>
    </div>
@endsection
