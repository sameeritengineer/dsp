<?php

namespace App\Http\Controllers\ClientAdmin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments for managed clients.
     */
    public function index(Request $request): View
    {
        $admin = auth('client')->user();
        
        // Only allow admins
        if (!$admin->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        // Get all sub-clients
        $managedClients = $admin->subClients()->get();
        $clientIds = $managedClients->pluck('id');

        $query = Payment::with('client')
            ->whereIn('client_id', $clientIds)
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
        $clients = $managedClients;

        // Calculate total revenue for all managed clients
        $totalRevenue = Payment::whereIn('client_id', $clientIds)->sum('amount');

        return view('client-admin.payments.index', compact('payments', 'clients', 'totalRevenue'));
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(): View
    {
        $admin = auth('client')->user();

        if (!$admin->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $clients = $admin->subClients()->get();
        $methods = ['Cash', 'UPI', 'Bank Transfer', 'Cheque', 'Online'];

        return view('client-admin.payments.create', compact('clients', 'methods'));
    }

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $admin = auth('client')->user();

        if (!$admin->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        // Verify the selected client is one of their sub-clients
        $client = Client::findOrFail($request->client_id);
        if ($client->parent_id !== $admin->id) {
            abort(403, 'Unauthorized');
        }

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

        return redirect()->route('client-admin.payments.index')
            ->with('success', 'Payment recorded successfully!');
    }

    /**
     * Show the form for editing the specified payment.
     */
    public function edit(Payment $payment): View
    {
        $admin = auth('client')->user();

        if (!$admin->isAdmin() || $payment->client->parent_id !== $admin->id) {
            abort(403, 'Unauthorized');
        }

        $clients = $admin->subClients()->get();
        $methods = ['Cash', 'UPI', 'Bank Transfer', 'Cheque', 'Online'];

        return view('client-admin.payments.edit', compact('payment', 'clients', 'methods'));
    }

    /**
     * Update the specified payment in storage.
     */
    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $admin = auth('client')->user();

        if (!$admin->isAdmin() || $payment->client->parent_id !== $admin->id) {
            abort(403, 'Unauthorized');
        }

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

        return redirect()->route('client-admin.payments.index')
            ->with('success', 'Payment updated successfully!');
    }

    /**
     * Remove the specified payment from storage.
     */
    public function destroy(Payment $payment): RedirectResponse
    {
        $admin = auth('client')->user();

        if (!$admin->isAdmin() || $payment->client->parent_id !== $admin->id) {
            abort(403, 'Unauthorized');
        }

        $payment->delete();

        return redirect()->route('client-admin.payments.index')
            ->with('success', 'Payment deleted successfully!');
    }

    /**
     * Show analytics for all managed clients.
     */
    public function analytics(Request $request): View
    {
        $admin = auth('client')->user();

        if (!$admin->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $groupBy = $request->get('group_by', 'monthly');
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');

        $clientIds = $admin->subClients()->pluck('id');
        $query = Payment::whereIn('client_id', $clientIds);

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

        $totalRevenue = Payment::whereIn('client_id', $clientIds)->sum('amount');

        return view('client-admin.payments.analytics', compact('groupedData', 'groupBy', 'totalRevenue', 'fromDate', 'toDate'));
    }
}
