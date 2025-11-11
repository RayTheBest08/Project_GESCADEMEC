<?php

namespace App\Http\Controllers;

use App\Models\{Payment, Enrollment};
use App\Http\Requests\PaymentStoreRequest;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('enrollment.student','enrollment.level')
            ->latest('paid_at')->paginate(20);

        return view('payments.index', compact('payments'));
    }

    public function store(PaymentStoreRequest $request)
    {
        $payment = Payment::create($request->validated());
        return back()->with('ok', 'Paiement enregistré.');
    }
}
