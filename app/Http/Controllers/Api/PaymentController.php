<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['unit_id']);
        $payments = $this->paymentService->getAll($filters, $request->input('per_page', 15));
        
        return response()->json($payments);
    }

    public function store(StorePaymentRequest $request)
    {
        $payment = $this->paymentService->create($request->validated());
        return response()->json($payment, 201);
    }

    public function show($id)
    {
        $payment = $this->paymentService->find($id);
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }
        return response()->json($payment);
    }

    public function destroy($id)
    {
        $payment = $this->paymentService->find($id);
        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        $this->paymentService->delete($id);
        return response()->json(['message' => 'Payment deleted']);
    }
}
