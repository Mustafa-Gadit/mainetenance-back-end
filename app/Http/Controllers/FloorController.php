<?php

namespace App\Http\Controllers;

use App\Http\Requests\Floor\StoreFloorRequest;
use App\Http\Requests\Floor\UpdateFloorRequest;
use App\Services\FloorService;
use Illuminate\Http\Request;

class FloorController extends Controller
{
    protected $service;

    public function __construct(FloorService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated($request->get('per_page', 15), ['*'], ['block.property']));
    }

    public function store(StoreFloorRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id, ['*'], ['block.property', 'units']));
    }

    public function update(UpdateFloorRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
