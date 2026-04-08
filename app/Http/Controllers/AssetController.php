<?php

namespace App\Http\Controllers;

use App\Http\Requests\Asset\StoreAssetRequest;
use App\Http\Requests\Asset\UpdateAssetRequest;
use App\Services\AssetService;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    protected $service;

    public function __construct(AssetService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated(
            $request->get('per_page', 15),
            ['*'],
            ['property', 'facility']
        ));
    }

    public function store(StoreAssetRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id, ['*'], ['property', 'facility']));
    }

    public function update(UpdateAssetRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
