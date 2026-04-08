<?php

namespace App\Repositories;

use App\Models\WorkOrder;
use App\Repositories\Interfaces\WorkOrderRepositoryInterface;

class WorkOrderRepository extends BaseRepository implements WorkOrderRepositoryInterface
{
    public function __construct(WorkOrder $workOrder)
    {
        parent::__construct($workOrder);
    }
}
