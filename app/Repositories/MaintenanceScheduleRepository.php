<?php

namespace App\Repositories;

use App\Models\MaintenanceSchedule;
use App\Repositories\Interfaces\MaintenanceScheduleRepositoryInterface;

class MaintenanceScheduleRepository extends BaseRepository implements MaintenanceScheduleRepositoryInterface
{
    public function __construct(MaintenanceSchedule $schedule)
    {
        parent::__construct($schedule);
    }
}
