<?php

namespace App\Services;

use App\Repositories\Interfaces\PaymentRepositoryInterface;
use App\Models\MaintenanceCharge;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    protected $paymentRepository;

    public function __construct(PaymentRepositoryInterface $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function getAll(array $filters = [], int $perPage = 15)
    {
        return $this->paymentRepository->paginate($perPage, $filters, ['unit']);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $payment = $this->paymentRepository->create($data);

            // Fetch pending and overdue charges for the unit
            $charges = MaintenanceCharge::where('unit_id', $payment->unit_id)
                ->whereIn('status', ['pending', 'overdue'])
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get();

            $remainingPaymentAmount = $payment->amount;

            // Simple allocation logic: flag charges as paid while amount holds, assuming exact 1:1 match for simplicity
            // To be more precise, an allocation pivot table would be better, but we are flagging them status-wise.
            foreach ($charges as $charge) {
                if ($remainingPaymentAmount >= $charge->amount) {
                    $charge->update(['status' => 'paid']);
                    $remainingPaymentAmount -= $charge->amount;
                }
            }

            return $payment;
        });
    }

    public function find($id)
    {
        return $this->paymentRepository->find($id, ['unit']);
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            return $this->paymentRepository->delete($id);
        });
    }
}
