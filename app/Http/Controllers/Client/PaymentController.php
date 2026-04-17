<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Display client's payment history.
     */
    public function index(): View
    {
        $user = auth('client')->user();
        $payments = $user->payments()
            ->orderBy('paid_at', 'desc')
            ->paginate(10);

        return view('client.payments.index', compact('payments'));
    }
}
