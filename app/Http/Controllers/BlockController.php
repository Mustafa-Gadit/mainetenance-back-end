<?php

namespace App\Http\Controllers;

use App\Http\Requests\Block\StoreBlockRequest;
use App\Http\Requests\Block\UpdateBlockRequest;
use App\Services\BlockService;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    protected $service;

    public function __construct(BlockService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated($request->get('per_page', 15), ['*'], ['property']));
    }

    public function store(StoreBlockRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id, ['*'], ['property', 'floors']));
    }

    public function update(UpdateBlockRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
