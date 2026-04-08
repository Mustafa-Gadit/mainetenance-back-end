<?php

namespace App\Http\Controllers;

use App\Http\Requests\Facility\StoreFacilityRequest;
use App\Http\Requests\Facility\UpdateFacilityRequest;
use App\Services\FacilityService;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    protected $service;

    public function __construct(FacilityService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated($request->get('per_page', 15), ['*'], ['properties']));
    }

    public function store(StoreFacilityRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id, ['*'], ['properties', 'assets']));
    }

    public function update(UpdateFacilityRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }

    public function attachToProperty(Request $request, string $id)
    {
        $request->validate(['property_id' => 'required|exists:properties,id']);
        return response()->json($this->service->attachToProperty($id, $request->property_id));
    }

    public function detachFromProperty(Request $request, string $id)
    {
        $request->validate(['property_id' => 'required|exists:properties,id']);
        return response()->json($this->service->detachFromProperty($id, $request->property_id));
    }
}
