<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MaintenanceChargeService;
use App\Http\Requests\StoreMaintenanceChargeRequest;
use App\Http\Requests\UpdateMaintenanceChargeRequest;
use Illuminate\Http\Request;

class MaintenanceChargeController extends Controller
{
    protected $chargeService;

    public function __construct(MaintenanceChargeService $chargeService)
    {
        $this->chargeService = $chargeService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['unit_id', 'month', 'year', 'status']);
        $charges = $this->chargeService->getAll($filters, $request->input('per_page', 15));
        
        return response()->json($charges);
    }

    public function store(StoreMaintenanceChargeRequest $request)
    {
        $charge = $this->chargeService->create($request->validated());
        return response()->json($charge, 201);
    }

    public function show($id)
    {
        $charge = $this->chargeService->find($id);
        if (!$charge) {
            return response()->json(['message' => 'Maintenance Charge not found'], 404);
        }
        return response()->json($charge);
    }

    public function update(UpdateMaintenanceChargeRequest $request, $id)
    {
        $charge = $this->chargeService->find($id);
        if (!$charge) {
            return response()->json(['message' => 'Maintenance Charge not found'], 404);
        }

        $this->chargeService->update($id, $request->validated());
        return response()->json($this->chargeService->find($id));
    }

    public function destroy($id)
    {
        $charge = $this->chargeService->find($id);
        if (!$charge) {
            return response()->json(['message' => 'Maintenance Charge not found'], 404);
        }

        $this->chargeService->delete($id);
        return response()->json(['message' => 'Maintenance Charge deleted']);
    }
}
