<?php

namespace App\Services;

use App\Repositories\Interfaces\TicketRepositoryInterface;
use Carbon\Carbon;

class TicketService extends BaseService
{
    public function __construct(TicketRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function assignTo(int $ticketId, int $employeeId)
    {
        return $this->update($ticketId, [
            'assigned_to' => $employeeId,
            'status' => 'assigned',
        ]);
    }

    public function updateStatus(int $ticketId, string $status)
    {
        $data = ['status' => $status];

        if ($status === 'resolved') {
            $data['resolved_at'] = Carbon::now();
        }

        return $this->update($ticketId, $data);
    }
}
