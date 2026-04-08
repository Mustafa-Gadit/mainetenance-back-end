<?php

namespace App\Services;

use App\Repositories\Interfaces\WorkOrderRepositoryInterface;
use Carbon\Carbon;

class WorkOrderService extends BaseService
{
    public function __construct(WorkOrderRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function startWork(int $id)
    {
        return $this->update($id, [
            'status' => 'in_progress',
            'started_at' => Carbon::now(),
        ]);
    }

    public function completeWork(int $id, string $notes = null)
    {
        return $this->update($id, [
            'status' => 'completed',
            'completed_at' => Carbon::now(),
            'notes' => $notes,
        ]);
    }

    public function logStatus(int $id, int $userId, string $status, string $comment = null)
    {
        $workOrder = $this->getById($id);
        return $workOrder->logs()->create([
            'user_id' => $userId,
            'status' => $status,
            'comment' => $comment,
        ]);
    }
}
