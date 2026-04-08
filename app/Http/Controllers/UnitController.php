<?php

namespace App\Http\Controllers;

use App\Http\Requests\Unit\AssignUserRequest;
use App\Http\Requests\Unit\StoreUnitRequest;
use App\Http\Requests\Unit\UpdateUnitRequest;
use App\Services\UnitService;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    protected $service;

    public function __construct(UnitService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated(
            $request->get('per_page', 15),
            ['*'],
            ['floor.block.property', 'unitType', 'users']
        ));
    }

    public function store(StoreUnitRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id, ['*'], ['floor.block.property', 'unitType', 'users']));
    }

    public function update(UpdateUnitRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }

    public function assignUser(AssignUserRequest $request, string $id)
    {
        return response()->json($this->service->assignUser(
            (int)$id,
            $request->user_id,
            $request->role_type,
            $request->start_date
        ));
    }
}
