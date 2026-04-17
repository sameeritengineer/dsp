@extends('client.layouts.app')

@section('title', 'Revenue Management')

@section('content')
<div class="header">
    <h1>Revenue Management</h1>
    <a href="{{ route('client-admin.payments.create') }}" class="button">+ Record Payment</a>
</div>

@if (session('success'))
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #166534; padding: 14px 16px; border-radius: 10px; margin-bottom: 18px;">
        {{ session('success') }}
    </div>
@endif

<!-- Revenue Summary -->
<div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 20px; padding: 20px;">
    <p style="color: rgba(255,255,255,0.8); font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin: 0;">Total Revenue</p>
    <h3 style="font-size: 28px; margin: 8px 0 0 0; color: white;">₹{{ number_format($totalRevenue / 100, 2) }}</h3>
</div>

<!-- Filters -->
<div class="card" style="background: white; margin-bottom: 20px; padding: 16px; border-radius: 8px;">
    <form method="GET" action="{{ route('client-admin.payments.index') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
        <div>
            <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Client:</label>
            <select name="client_id" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="">All Clients</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(request('client_id') == $client->id)>
                        {{ $client->business_name ?? $client->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">From Date:</label>
            <input type="date" name="from_date" value="{{ request('from_date') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div>
            <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">To Date:</label>
            <input type="date" name="to_date" value="{{ request('to_date') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div style="display: flex; gap: 8px; align-items: flex-end;">
            <button type="submit" class="button" style="flex: 1; margin: 0;">Filter</button>
            <a href="{{ route('client-admin.payments.index') }}" class="button-secondary" style="padding: 8px 16px; text-decoration: none;">Clear</a>
        </div>
    </form>
</div>

<!-- Payments Table -->
@if($payments->count() > 0)
    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa; border-bottom: 1px solid #e5e7eb;">
                <tr>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Client</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Amount</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Method</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Reference</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Paid On</th>
                    <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 16px; color: #333;">
                            <a href="#" style="color: #667eea; text-decoration: none; font-weight: 600;">
                                {{ $payment->client->business_name ?? $payment->client->name }}
                            </a>
                        </td>
                        <td style="padding: 16px; font-weight: bold; color: #10b981;">₹{{ number_format($payment->amount / 100, 2) }}</td>
                        <td style="padding: 16px;">
                            <span style="display: inline-block; background: #dbeafe; color: #1e40af; padding: 6px 10px; border-radius: 20px; font-size: 12px;">
                                {{ $payment->payment_method ?? 'N/A' }}
                            </span>
                        </td>
                        <td style="padding: 16px; color: #666;">{{ $payment->reference ?? '-' }}</td>
                        <td style="padding: 16px; color: #666;">{{ $payment->paid_at->format('d M Y') }}</td>
                        <td style="padding: 16px;">
                            <a href="{{ route('client-admin.payments.edit', $payment) }}" class="button-secondary" style="font-size: 12px; padding: 6px 10px;">Edit</a>
                            <form action="{{ route('client-admin.payments.destroy', $payment) }}" method="POST" style="display: inline-block; margin-left: 4px;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button-secondary" style="background: #fee2e2; color: #991b1b; border-color: #fecaca; font-size: 12px; padding: 6px 10px;" onclick="return confirm('Delete this payment?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div style="margin-top: 18px;">
            {{ $payments->links() }}
        </div>
    @endif
@else
    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); padding: 40px; text-align: center;">
        <p style="color: #666; font-size: 16px;">No payments recorded yet.</p>
    </div>
@endif
@endsection
