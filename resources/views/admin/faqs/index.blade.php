@extends('admin.layouts.app')

@section('title', 'Client FAQs')

@section('content')
    <div class="card">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <div>
                <h2>FAQs for {{ $client->name }}</h2>
                <p style="color: #64748b; margin-top: 6px;">Client niche: {{ ucfirst($client->niche) }}</p>
            </div>
            <a href="{{ route('admin.clients.faqs.create', $client) }}" class="button">Add FAQ</a>
        </div>

        @if($faqs->isEmpty())
            <p>No FAQs found for this client.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Question</th>
                    <th>Answer</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($faqs as $faq)
                    <tr>
                        <td>{{ $faq->question }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($faq->answer, 100) }}</td>
                        <td>
                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="button-secondary">Edit</a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" style="display:inline-block; margin-left: 4px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button-secondary" style="background: #fee2e2; color: #991b1b; border-color: #fecaca;">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="margin-top: 18px;">
                {{ $faqs->links() }}
            </div>
        @endif
    </div>
@endsection
