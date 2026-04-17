<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $clientsCount = Client::count();
        $faqsCount = Faq::count();
        $leadsCount = Lead::count();
        $recentLeads = Lead::with('client')->latest()->take(5)->get();

        // Revenue Analytics
        $totalRevenue = Payment::sum('amount');
        $monthlyRevenue = Payment::whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');
        $recentPayments = Payment::with('client')->orderBy('paid_at', 'desc')->take(5)->get();

        return view('admin.dashboard.index', compact(
            'clientsCount',
            'faqsCount',
            'leadsCount',
            'recentLeads',
            'totalRevenue',
            'monthlyRevenue',
            'recentPayments'
        ));
    }
}
