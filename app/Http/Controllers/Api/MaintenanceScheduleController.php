<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MaintenanceScheduleService;
use App\Http\Requests\StoreMaintenanceScheduleRequest;
use App\Http\Requests\UpdateMaintenanceScheduleRequest;
use Illuminate\Http\Request;

class MaintenanceScheduleController extends Controller
{
    protected $scheduleService;

    public function __construct(MaintenanceScheduleService $scheduleService)
    {
        $this->scheduleService = $scheduleService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['property_id', 'asset_id', 'facility_id', 'frequency', 'assigned_to']);
        $schedules = $this->scheduleService->getAll($filters, $request->input('per_page', 15));
        
        return response()->json($schedules);
    }

    public function store(StoreMaintenanceScheduleRequest $request)
    {
        $schedule = $this->scheduleService->create($request->validated());
        return response()->json($schedule, 201);
    }

    public function show($id)
    {
        $schedule = $this->scheduleService->find($id);
        if (!$schedule) {
            return response()->json(['message' => 'Maintenance Schedule not found'], 404);
        }
        return response()->json($schedule);
    }

    public function update(UpdateMaintenanceScheduleRequest $request, $id)
    {
        $schedule = $this->scheduleService->find($id);
        if (!$schedule) {
            return response()->json(['message' => 'Maintenance Schedule not found'], 404);
        }

        $this->scheduleService->update($id, $request->validated());
        return response()->json($this->scheduleService->find($id));
    }

    public function destroy($id)
    {
        $schedule = $this->scheduleService->find($id);
        if (!$schedule) {
            return response()->json(['message' => 'Maintenance Schedule not found'], 404);
        }

        $this->scheduleService->delete($id);
        return response()->json(['message' => 'Maintenance Schedule deleted']);
    }
}
