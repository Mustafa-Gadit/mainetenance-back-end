<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeProfile\StoreEmployeeProfileRequest;
use App\Http\Requests\EmployeeProfile\UpdateEmployeeProfileRequest;
use App\Services\EmployeeProfileService;
use Illuminate\Http\Request;

class EmployeeProfileController extends Controller
{
    protected $service;

    public function __construct(EmployeeProfileService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated($request->get('per_page', 15), ['*'], ['user']));
    }

    public function store(StoreEmployeeProfileRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id, ['*'], ['user']));
    }

    public function update(UpdateEmployeeProfileRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
