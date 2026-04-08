<?php

namespace App\Services;

use App\Repositories\Interfaces\UnitRepositoryInterface;
use Carbon\Carbon;

class UnitService extends BaseService
{
    public function __construct(UnitRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function assignUser(int $unitId, int $userId, string $roleType, string $startDate)
    {
        $unit = $this->getById($unitId);

        // Deactivate current active user of same role type if exists
        $activeOccupant = $unit->users()
            ->wherePivot('role_type', $roleType)
            ->wherePivotNull('end_date')
            ->first();

        if ($activeOccupant) {
            $unit->users()->updateExistingPivot($activeOccupant->id, [
                'end_date' => Carbon::parse($startDate)->subDay()->toDateString(),
            ]);
        }

        // Attach new user
        $unit->users()->attach($userId, [
            'role_type' => $roleType,
            'start_date' => $startDate,
        ]);

        return $unit->load('users');
    }
}
