<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkOrder\LogWorkOrderStatusRequest;
use App\Http\Requests\WorkOrder\StoreWorkOrderRequest;
use App\Services\WorkOrderService;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    protected $service;

    public function __construct(WorkOrderService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated(
            $request->get('per_page', 15),
            ['*'],
            ['ticket', 'assignedTo', 'logs.user']
        ));
    }

    public function store(StoreWorkOrderRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById(
            (int)$id,
            ['*'],
            ['ticket', 'assignedTo', 'logs.user']
        ));
    }

    public function start(string $id)
    {
        return response()->json($this->service->startWork((int)$id));
    }

    public function complete(Request $request, string $id)
    {
        $request->validate(['notes' => 'nullable|string']);
        return response()->json($this->service->completeWork((int)$id, $request->notes));
    }

    public function logStatus(LogWorkOrderStatusRequest $request, string $id)
    {
        return response()->json($this->service->logStatus(
            (int)$id,
            $request->user()->id,
            $request->status,
            $request->comment
        ));
    }

    public function destroy(string $id)
    {
        $this->service->delete((int)$id);
        return response()->json(null, 204);
    }
}
