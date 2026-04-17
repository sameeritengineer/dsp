<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();

        $stats = [
            'faqs_count' => $client->faqs()->count(),
            'leads_count' => $client->leads()->count(),
            'recent_leads' => $client->leads()->latest()->take(5)->get(),
        ];

        return view('client.dashboard.index', compact('client', 'stats'));
    }
}
