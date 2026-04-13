<?php

namespace App\Services;

use App\Repositories\Interfaces\MaintenanceScheduleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MaintenanceScheduleService
{
    protected $scheduleRepository;

    public function __construct(MaintenanceScheduleRepositoryInterface $scheduleRepository)
    {
        $this->scheduleRepository = $scheduleRepository;
    }

    public function getAll(array $filters = [], int $perPage = 15)
    {
        return $this->scheduleRepository->paginate($perPage, $filters, ['property', 'asset', 'facility', 'assignedTo']);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->scheduleRepository->create($data);
        });
    }

    public function find($id)
    {
        return $this->scheduleRepository->find($id, ['property', 'asset', 'facility', 'assignedTo']);
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            return $this->scheduleRepository->update($id, $data);
        });
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            return $this->scheduleRepository->delete($id);
        });
    }
}
