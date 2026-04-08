<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketCategory\StoreTicketCategoryRequest;
use App\Http\Requests\TicketCategory\UpdateTicketCategoryRequest;
use App\Services\TicketCategoryService;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    protected $service;

    public function __construct(TicketCategoryService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated($request->get('per_page', 15)));
    }

    public function store(StoreTicketCategoryRequest $request)
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id));
    }

    public function update(UpdateTicketCategoryRequest $request, string $id)
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
