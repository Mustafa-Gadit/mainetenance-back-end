<?php

namespace App\Services;

use App\Repositories\Interfaces\MaintenanceChargeRepositoryInterface;
use Illuminate\Support\Facades\DB;

class MaintenanceChargeService
{
    protected $chargeRepository;

    public function __construct(MaintenanceChargeRepositoryInterface $chargeRepository)
    {
        $this->chargeRepository = $chargeRepository;
    }

    public function getAll(array $filters = [], int $perPage = 15)
    {
        return $this->chargeRepository->paginate($perPage, $filters, ['unit']);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->chargeRepository->create($data);
        });
    }

    public function find($id)
    {
        return $this->chargeRepository->find($id, ['unit']);
    }

    public function update($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            return $this->chargeRepository->update($id, $data);
        });
    }

    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            return $this->chargeRepository->delete($id);
        });
    }
}
