@extends('admin.layouts.app')

@section('title', 'Add FAQ')

@section('content')
    <div class="card">
        <h2>Add FAQ for {{ $client->name }}</h2>

        <form action="{{ route('admin.clients.faqs.store', $client) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="question">Question</label>
                <textarea id="question" name="question" required>{{ old('question') }}</textarea>
            </div>

            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" required>{{ old('answer') }}</textarea>
            </div>

            <button type="submit" class="button">Save FAQ</button>
        </form>
    </div>
@endsection
