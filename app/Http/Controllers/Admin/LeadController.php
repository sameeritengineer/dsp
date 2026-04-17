<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::orderBy('name')->get();
        $leads = Lead::with('client')->latest();

        if ($request->filled('client_id')) {
            $leads->where('client_id', $request->client_id);
        }

        $leads = $leads->paginate(15)->withQueryString();

        return view('admin.leads.index', compact('leads', 'clients'));
    }
}
