@extends('admin.layouts.app')

@section('title', 'Revenue Management')

@section('content')
<div class="card">
    <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <h2>Revenue Management</h2>
        <a href="{{ route('admin.payments.create') }}" class="button">+ Record Payment</a>
    </div>

    <div style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; text-align: center;">
        <p style="color: rgba(255,255,255,0.8); font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 8px 0;">Total Revenue</p>
        <h3 style="font-size: 32px; margin: 0; color: white;">₹{{ number_format($totalRevenue / 100, 2) }}</h3>
    </div>

    @if (session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #166534; padding: 14px 16px; border-radius: 10px; margin-bottom: 18px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin-bottom: 18px; padding: 16px; background: #f8fafc; border-radius: 12px;">
        <form method="GET" style="display: grid; gap: 12px; grid-template-columns: 1fr 1fr 1fr auto;">
            <div>
                <label style="display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600;">Client</label>
                <select name="client_id" style="width: 100%;">
                    <option value="">All Clients</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(request('client_id') == $client->id)>
                            {{ $client->business_name ?? $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600;">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" style="width: 100%;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600;">To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" style="width: 100%;">
            </div>
            <div style="display: flex; gap: 8px; align-items: flex-end;">
                <button type="submit" class="button">Filter</button>
                <a href="{{ route('admin.payments.index') }}" class="button-secondary">Clear</a>
            </div>
        </form>
    </div>

    @if($payments->count() > 0)
        <table>
            <thead>
            <tr>
                <th>Client</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Reference</th>
                <th>Paid On</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($payments as $payment)
                <tr>
                    <td><a href="{{ route('admin.payments.client-payments', $payment->client) }}" style="color: #2563eb; text-decoration: none;">{{ $payment->client->business_name ?? $payment->client->name }}</a></td>
                    <td style="font-weight: bold;">₹{{ number_format($payment->amount / 100, 2) }}</td>
                    <td>{{ $payment->payment_method ?? '-' }}</td>
                    <td>{{ $payment->reference ?? '-' }}</td>
                    <td>{{ $payment->paid_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.payments.edit', $payment) }}" class="button-secondary">Edit</a>
                        <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" style="display:inline-block; margin-left: 4px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button-secondary" style="background: #fee2e2; color: #991b1b; border-color: #fecaca;" onclick="return confirm('Delete this payment?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div style="margin-top: 18px;">
            {{ $payments->links() }}
        </div>
    @else
        <p style="text-align: center; color: #666; padding: 30px;">No payments recorded yet.</p>
    @endif
</div>
@endsection
