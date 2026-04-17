@extends('admin.layouts.app')

@section('title', 'Clients')

@section('content')
    <div class="card">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <div><h2>Clients</h2></div>
            <a href="{{ route('admin.clients.create') }}" class="button">New Client</a>
        </div>

        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Niche</th>
                <th>API Key</th>
                <th>Website</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($clients as $client)
                <tr>
                    <td>{{ $client->business_name ?? $client->name }}</td>
                    <td>{{ ucfirst($client->niche) }}</td>
                    <td><span class="tag">{{ $client->api_key }}</span></td>
                    <td><a href="{{ route('client.show', $client->api_key) }}" target="_blank" style="color: #2563eb;">View Site</a></td>
                    <td>
                        <a href="{{ route('admin.clients.edit', $client) }}" class="button-secondary">Edit</a>
                        <a href="{{ route('admin.clients.faqs.index', $client) }}" class="button-secondary">FAQs</a>
                        <a href="{{ route('admin.payments.client-payments', $client) }}" class="button-secondary">Payments</a>
                        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" style="display:inline-block; margin-left: 4px;">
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
            {{ $clients->links() }}
        </div>
    </div>
@endsection
