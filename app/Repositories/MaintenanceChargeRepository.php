<?php

namespace App\Repositories;

use App\Models\MaintenanceCharge;
use App\Repositories\Interfaces\MaintenanceChargeRepositoryInterface;

class MaintenanceChargeRepository extends BaseRepository implements MaintenanceChargeRepositoryInterface
{
    public function __construct(MaintenanceCharge $charge)
    {
        parent::__construct($charge);
    }
}
