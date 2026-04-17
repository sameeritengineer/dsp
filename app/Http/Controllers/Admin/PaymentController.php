<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(Request $request): View
    {
        $query = Payment::with('client')
            ->orderBy('paid_at', 'desc')
            ->orderBy('created_at', 'desc');

        // Filter by client
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('paid_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('paid_at', '<=', $request->to_date);
        }

        $payments = $query->paginate(20);
        $clients = Client::orderBy('business_name')->get();

        // Calculate total revenue
        $totalRevenue = Payment::sum('amount');

        return view('admin.payments.index', compact('payments', 'clients', 'totalRevenue'));
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(): View
    {
        $clients = Client::orderBy('business_name')->get();
        $methods = ['Cash', 'UPI', 'Bank Transfer', 'Cheque', 'Online'];

        return view('admin.payments.create', compact('clients', 'methods'));
    }

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
            'paid_at' => 'required|date',
            'note' => 'nullable|string|max:500',
        ]);

        // Convert amount to paise (integer)
        $validated['amount'] = (int) ($validated['amount'] * 100);

        Payment::create($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment recorded successfully!');
    }

    /**
     * Show the form for editing the specified payment.
     */
    public function edit(Payment $payment): View
    {
        $clients = Client::orderBy('business_name')->get();
        $methods = ['Cash', 'UPI', 'Bank Transfer', 'Cheque', 'Online'];

        return view('admin.payments.edit', compact('payment', 'clients', 'methods'));
    }

    /**
     * Update the specified payment in storage.
     */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:100',
            'paid_at' => 'required|date',
            'note' => 'nullable|string|max:500',
        ]);

        // Convert amount to paise (integer)
        $validated['amount'] = (int) ($validated['amount'] * 100);

        $payment->update($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment updated successfully!');
    }

    /**
     * Remove the specified payment from storage.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully!');
    }

    /**
     * Show payment details for a specific client.
     */
    public function clientPayments(Client $client): View
    {
        $payments = $client->payments()
            ->orderBy('paid_at', 'desc')
            ->paginate(10);

        $totalPaid = $client->totalPaidAmount();

        return view('admin.payments.client-payments', compact('client', 'payments', 'totalPaid'));
    }

    /**
     * Show grouped payment analytics (daily, monthly, yearly).
     */
    public function analytics(Request $request): View
    {
        $groupBy = $request->get('group_by', 'monthly'); // default to monthly
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');

        $query = Payment::query();

        // Apply date filters if provided
        if ($fromDate) {
            $query->whereDate('paid_at', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('paid_at', '<=', $toDate);
        }

        // Group and aggregate based on selected grouping
        $groupedData = [];

        if ($groupBy === 'daily') {
            $groupedData = $query
                ->selectRaw('DATE(paid_at) as period, COUNT(*) as transaction_count, SUM(amount) as total_amount')
                ->where('paid_at', '!=', null)
                ->groupByRaw('DATE(paid_at)')
                ->orderByRaw('DATE(paid_at) DESC')
                ->get()
                ->map(function ($item) {
                    return [
                        'period' => \Carbon\Carbon::parse($item->period)->format('d M Y'),
                        'period_raw' => $item->period,
                        'transaction_count' => $item->transaction_count,
                        'total_amount' => $item->total_amount,
                        'average_amount' => $item->total_amount / $item->transaction_count,
                    ];
                });
        } elseif ($groupBy === 'yearly') {
            $groupedData = $query
                ->selectRaw('YEAR(paid_at) as period, COUNT(*) as transaction_count, SUM(amount) as total_amount')
                ->where('paid_at', '!=', null)
                ->groupByRaw('YEAR(paid_at)')
                ->orderByRaw('YEAR(paid_at) DESC')
                ->get()
                ->map(function ($item) {
                    return [
                        'period' => $item->period,
                        'period_raw' => $item->period,
                        'transaction_count' => $item->transaction_count,
                        'total_amount' => $item->total_amount,
                        'average_amount' => $item->total_amount / $item->transaction_count,
                    ];
                });
        } else {
            // Monthly grouping - MySQL compatible
            $groupedData = $query
                ->selectRaw('YEAR(paid_at) as year, MONTH(paid_at) as month, COUNT(*) as transaction_count, SUM(amount) as total_amount')
                ->where('paid_at', '!=', null)
                ->groupByRaw('YEAR(paid_at), MONTH(paid_at)')
                ->orderByRaw('YEAR(paid_at) DESC, MONTH(paid_at) DESC')
                ->get()
                ->map(function ($item) {
                    $date = \Carbon\Carbon::createFromFormat('Y-m', $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT));
                    return [
                        'period' => $date->format('M Y'),
                        'period_raw' => $date->format('Y-m'),
                        'transaction_count' => $item->transaction_count,
                        'total_amount' => $item->total_amount,
                        'average_amount' => $item->total_amount / $item->transaction_count,
                    ];
                });
        }

        $totalRevenue = Payment::sum('amount');

        return view('admin.payments.analytics', compact('groupedData', 'groupBy', 'totalRevenue', 'fromDate', 'toDate'));
    }
}
