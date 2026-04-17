@extends('admin.layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="card" style="max-width: 600px;">
    <h2>Edit Payment</h2>
    
    <form action="{{ route('admin.payments.update', $payment) }}" method="POST" style="margin-top: 18px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="client_id">Client <span style="color: #991b1b;">*</span></label>
            <select id="client_id" name="client_id" required style="width: 100%;">
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id', $payment->client_id) == $client->id)>
                        {{ $client->business_name ?? $client->name }} ({{ $client->email }})
                    </option>
                @endforeach
            </select>
            @error('client_id')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="amount">Amount (₹) <span style="color: #991b1b;">*</span></label>
            <input type="number" id="amount" name="amount" step="0.01" min="0" required value="{{ old('amount', $payment->amount / 100) }}" style="width: 100%;">
            @error('amount')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="payment_method">Payment Method</label>
            <select id="payment_method" name="payment_method" style="width: 100%;">
                <option value="">Select method...</option>
                @foreach($methods as $method)
                    <option value="{{ $method }}" @selected(old('payment_method', $payment->payment_method) == $method)>{{ $method }}</option>
                @endforeach
            </select>
            @error('payment_method')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="reference">Reference (Transaction ID / Note)</label>
            <input type="text" id="reference" name="reference" value="{{ old('reference', $payment->reference) }}" style="width: 100%;">
            @error('reference')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="paid_at">Payment Date <span style="color: #991b1b;">*</span></label>
            <input type="date" id="paid_at" name="paid_at" required value="{{ old('paid_at', $payment->paid_at->format('Y-m-d')) }}" style="width: 100%;">
            @error('paid_at')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="note">Additional Notes</label>
            <textarea id="note" name="note" style="width: 100%;">{{ old('note', $payment->note) }}</textarea>
            @error('note')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button type="submit" class="button">Update Payment</button>
            <a href="{{ route('admin.payments.index') }}" class="button-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
