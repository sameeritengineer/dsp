@extends('client.layouts.app')

@section('title', 'Record Payment')

@section('content')
<div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); max-width: 600px; padding: 24px;">
    <h2>Record Payment</h2>
    
    <form action="{{ route('client-admin.payments.store') }}" method="POST" style="margin-top: 18px;">
        @csrf

        <div style="margin-bottom: 18px;">
            <label for="client_id" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Client <span style="color: #991b1b;">*</span></label>
            <select id="client_id" name="client_id" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="">Select a client...</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                        {{ $client->business_name ?? $client->name }} ({{ $client->email }})
                    </option>
                @endforeach
            </select>
            @error('client_id')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label for="amount" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Amount (₹) <span style="color: #991b1b;">*</span></label>
            <input type="number" id="amount" name="amount" step="0.01" min="0" required placeholder="0.00" value="{{ old('amount') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            @error('amount')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label for="payment_method" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Payment Method</label>
            <select id="payment_method" name="payment_method" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="">Select method...</option>
                @foreach($methods as $method)
                    <option value="{{ $method }}" @selected(old('payment_method') == $method)>{{ $method }}</option>
                @endforeach
            </select>
            @error('payment_method')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label for="reference" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Reference (Transaction ID / Note)</label>
            <input type="text" id="reference" name="reference" placeholder="e.g., TXN123456" value="{{ old('reference') }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            @error('reference')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 18px;">
            <label for="paid_at" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Payment Date <span style="color: #991b1b;">*</span></label>
            <input type="date" id="paid_at" name="paid_at" required value="{{ old('paid_at', date('Y-m-d')) }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            @error('paid_at')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 24px;">
            <label for="note" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Additional Notes</label>
            <textarea id="note" name="note" placeholder="Any additional information..." style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">{{ old('note') }}</textarea>
            @error('note')
                <p style="color: #991b1b; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; gap: 12px;">
            <button type="submit" class="button" style="flex: 1;">Record Payment</button>
            <a href="{{ route('client-admin.payments.index') }}" class="button-secondary" style="flex: 1; text-align: center; text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>
@endsection
