<?php

namespace App\Services;

use App\Repositories\Interfaces\ExpenseRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ExpenseService
{
    protected $expenseRepository;

    public function __construct(ExpenseRepositoryInterface $expenseRepository)
    {
        $this->expenseRepository = $expenseRepository;
    }

    public function getAll(array $filters = [], int $perPage = 15)
    {
        return $this->expenseRepository->paginate($perPage, $filters, ['property', 'facility', 'asset']);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (isset($data['invoice_file']) && $data['invoice_file'] instanceof UploadedFile) {
                $path = $data['invoice_file']->store('invoices', 'public');
                $data['invoice_file'] = $path;
            }

            return $this->expenseRepository->create($data);
        });
    }

    public function find($id)
    {
        return $this->expenseRepository->find($id, ['property', 'facility', 'asset']);
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $expense = $this->expenseRepository->find($id);
            
            if (isset($data['invoice_file']) && $data['invoice_file'] instanceof UploadedFile) {
                // Delete old file if exists
                if ($expense->invoice_file && Storage::disk('public')->exists($expense->invoice_file)) {
                    Storage::disk('public')->delete($expense->invoice_file);
                }
                $path = $data['invoice_file']->store('invoices', 'public');
                $data['invoice_file'] = $path;
            }

            return $this->expenseRepository->update($id, $data);
        });
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $expense = $this->expenseRepository->find($id);
            // Delete associated file
            if ($expense && $expense->invoice_file && Storage::disk('public')->exists($expense->invoice_file)) {
                Storage::disk('public')->delete($expense->invoice_file);
            }

            return $this->expenseRepository->delete($id);
        });
    }
}
