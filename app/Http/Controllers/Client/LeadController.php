<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LeadController extends Controller
{
    public function index()
    {
        $client = Auth::guard('client')->user();
        $leads = $client->leads()->latest()->paginate(15);

        return view('client.leads.index', compact('leads'));
    }
}
