@extends('admin.layouts.app')

@section('title', 'Leads')

@section('content')
    <div class="card">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <div><h2>Leads</h2></div>
            <form method="GET" action="{{ route('admin.leads.index') }}" style="display:flex; gap: 12px; align-items: center;">
                <select name="client_id" style="min-width: 220px; padding: 10px 12px; border-radius: 10px; border: 1px solid #cbd5e1;">
                    <option value="">All clients</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="button">Filter</button>
            </form>
        </div>

        <table>
            <thead>
            <tr>
                <th>Client</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Created At</th>
            </tr>
            </thead>
            <tbody>
            @forelse($leads as $lead)
                <tr>
                    <td>{{ $lead->client->name ?? 'N/A' }}</td>
                    <td>{{ $lead->name ?? '—' }}</td>
                    <td>{{ $lead->phone ?? '—' }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($lead->message ?? '', 80) }}</td>
                    <td>{{ $lead->created_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No leads found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div style="margin-top: 18px;">
            {{ $leads->links() }}
        </div>
    </div>
@endsection
