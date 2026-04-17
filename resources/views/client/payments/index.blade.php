@extends('client.layouts.app')

@section('title', 'Payment History')

@section('content')
<div class="mx-auto w-full max-w-7xl px-1 pb-8">
    <div class="mb-5 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800">
        <strong>Note:</strong> Payments are managed manually by admin. Contact support for payment-related requests.
    </div>

    <section class="mb-6 rounded-3xl border border-emerald-300 bg-gradient-to-r from-emerald-600 to-teal-700 px-6 py-7 text-white shadow-xl">
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-100">Total Amount Paid</p>
        <h2 class="mt-2 text-4xl font-extrabold">₹{{ number_format(auth('client')->user()->totalPaidAmount() / 100, 2) }}</h2>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        @if($payments->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Amount</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Method</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Reference</th>
                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Paid On</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($payments as $payment)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 text-sm font-bold text-emerald-700">₹{{ number_format($payment->amount / 100, 2) }}</td>
                                <td class="px-4 py-3"><span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-800">{{ $payment->payment_method ?? 'Payment' }}</span></td>
                                <td class="px-4 py-3 text-sm text-slate-600">{{ $payment->reference ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-600">{{ $payment->paid_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="border-t border-slate-200 px-4 py-4">{{ $payments->links() }}</div>
            @endif
        @else
            <div class="px-6 py-12 text-center text-sm text-slate-500">No payments recorded yet.</div>
        @endif
    </section>
</div>
@endsection
