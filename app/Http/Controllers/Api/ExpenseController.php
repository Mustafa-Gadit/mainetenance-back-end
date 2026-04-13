<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExpenseService;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    protected $expenseService;

    public function __construct(ExpenseService $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['property_id', 'facility_id', 'asset_id']);
        $expenses = $this->expenseService->getAll($filters, $request->input('per_page', 15));
        
        return response()->json($expenses);
    }

    public function store(StoreExpenseRequest $request)
    {
        $expense = $this->expenseService->create($request->validated());
        return response()->json($expense, 201);
    }

    public function show($id)
    {
        $expense = $this->expenseService->find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }
        return response()->json($expense);
    }

    public function update(UpdateExpenseRequest $request, $id)
    {
        $expense = $this->expenseService->find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        $this->expenseService->update($id, $request->validated());
        return response()->json($this->expenseService->find($id));
    }

    public function destroy($id)
    {
        $expense = $this->expenseService->find($id);
        if (!$expense) {
            return response()->json(['message' => 'Expense not found'], 404);
        }

        $this->expenseService->delete($id);
        return response()->json(['message' => 'Expense deleted']);
    }
}
