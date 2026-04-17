@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <h2>Dashboard</h2>
        <div class="grid" style="margin-top: 18px;">
            <div class="card">
                <h3>Clients</h3>
                <p style="font-size: 32px; margin: 14px 0;">{{ $clientsCount }}</p>
            </div>
            <div class="card">
                <h3>FAQs</h3>
                <p style="font-size: 32px; margin: 14px 0;">{{ $faqsCount }}</p>
            </div>
            <div class="card">
                <h3>Leads</h3>
                <p style="font-size: 32px; margin: 14px 0;">{{ $leadsCount }}</p>
            </div>
            <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                <h3 style="color: white;">Total Revenue</h3>
                <p style="font-size: 32px; margin: 14px 0;">₹{{ number_format($totalRevenue / 100, 2) }}</p>
            </div>
            <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
                <h3 style="color: white;">Monthly Revenue</h3>
                <p style="font-size: 32px; margin: 14px 0;">₹{{ number_format($monthlyRevenue / 100, 2) }}</p>
            </div>
        </div>
    </div>

    <div class="card" style="margin-top: 18px;">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
            <h2>Recent Payments</h2>
            <a href="{{ route('admin.payments.index') }}" style="color: #2563eb;">View All →</a>
        </div>
        @if($recentPayments->isEmpty())
            <p>No payments recorded yet.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Paid On</th>
                </tr>
                </thead>
                <tbody>
                @foreach($recentPayments as $payment)
                    <tr>
                        <td>{{ $payment->client->business_name ?? $payment->client->name }}</td>
                        <td style="font-weight: bold;">₹{{ number_format($payment->amount / 100, 2) }}</td>
                        <td>{{ $payment->payment_method ?? 'N/A' }}</td>
                        <td>{{ $payment->paid_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card" style="margin-top: 18px;">
        <h2>Recent Leads</h2>
        @if($recentLeads->isEmpty())
            <p>No recent leads found.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Received</th>
                </tr>
                </thead>
                <tbody>
                @foreach($recentLeads as $lead)
                    <tr>
                        <td>{{ $lead->client->name ?? 'N/A' }}</td>
                        <td>{{ $lead->name ?? 'N/A' }}</td>
                        <td>{{ $lead->phone ?? 'N/A' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($lead->message, 50) }}</td>
                        <td>{{ $lead->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
