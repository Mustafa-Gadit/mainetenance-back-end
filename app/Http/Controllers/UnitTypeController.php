<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitType\StoreUnitTypeRequest;
use App\Http\Requests\UnitType\UpdateUnitTypeRequest;
use App\Services\UnitTypeService;
use Illuminate\Http\Request;

class UnitTypeController extends Controller
{
    protected $service;

    public function __construct(UnitTypeService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated($request->get('per_page', 15)));
    }

    public function store(StoreUnitTypeRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id));
    }

    public function update(UpdateUnitTypeRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
