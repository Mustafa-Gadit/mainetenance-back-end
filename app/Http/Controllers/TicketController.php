<?php

namespace App\Http\Controllers;

use App\Http\Requests\Ticket\AssignTicketRequest;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Http\Requests\Ticket\UpdateTicketStatusRequest;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected $service;

    public function __construct(TicketService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        return response()->json($this->service->getPaginated(
            $request->get('per_page', 15),
            ['*'],
            ['user', 'unit', 'category', 'assignedTo', 'property', 'facility', 'asset']
        ));
    }

    public function store(StoreTicketRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        
        return response()->json($this->service->create($data), 201);
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById(
            $id,
            ['*'],
            ['user', 'unit', 'category', 'assignedTo', 'property', 'facility', 'asset']
        ));
    }

    public function assign(AssignTicketRequest $request, string $id)
    {
        return response()->json($this->service->assignTo((int)$id, $request->assigned_to));
    }

    public function updateStatus(UpdateTicketStatusRequest $request, string $id)
    {
        return response()->json($this->service->updateStatus((int)$id, $request->status));
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
