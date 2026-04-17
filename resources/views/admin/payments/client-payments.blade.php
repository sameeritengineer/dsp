@extends('admin.layouts.app')

@section('title', $client->business_name ?? $client->name)

@section('content')
<div class="card">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.clients.index') }}" style="color: #2563eb; text-decoration: none; font-size: 14px;">← Back to Clients</a>
        <h2 style="margin: 8px 0 0 0;">{{ $client->business_name ?? $client->name }}</h2>
        <p style="color: #666; margin: 4px 0 0 0;">Payment History</p>
    </div>

    <div class="grid" style="margin-bottom: 20px;">
        <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
            <p style="color: rgba(255,255,255,0.8); font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Total Paid</p>
            <h3 style="font-size: 28px; margin: 8px 0 0 0; color: white;">₹{{ number_format($totalPaid / 100, 2) }}</h3>
        </div>
        <div class="card">
            <p style="font-weight: 600; margin: 0; color: #666; font-size: 13px;">Client Information</p>
            <p style="margin: 8px 0 4px 0; font-size: 14px;"><span style="font-weight: 600;">Email:</span> {{ $client->email }}</p>
            <p style="margin: 0; font-size: 14px;"><span style="font-weight: 600;">Phone:</span> {{ $client->phone ?? 'N/A' }}</p>
        </div>
    </div>

    @if (session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #166534; padding: 14px 16px; border-radius: 10px; margin-bottom: 18px;">
            {{ session('success') }}
        </div>
    @endif

    @if($payments->count() > 0)
        <table>
            <thead>
            <tr>
                <th>Amount</th>
                <th>Method</th>
                <th>Reference</th>
                <th>Paid On</th>
                <th>Note</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($payments as $payment)
                <tr>
                    <td style="font-weight: bold;">₹{{ number_format($payment->amount / 100, 2) }}</td>
                    <td><span class="tag" style="background: #dbeafe; color: #1e40af;">{{ $payment->payment_method ?? 'N/A' }}</span></td>
                    <td>{{ $payment->reference ?? '-' }}</td>
                    <td>{{ $payment->paid_at->format('d M Y') }}</td>
                    <td style="font-size: 13px; color: #666;">{{ $payment->note ? Illuminate\Support\Str::limit($payment->note, 30) : '-' }}</td>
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

        @if($payments->hasPages())
            <div style="margin-top: 18px;">
                {{ $payments->links() }}
            </div>
        @endif
    @else
        <p style="text-align: center; color: #666; padding: 30px;">No payments recorded for this client.</p>
    @endif
</div>
@endsection
