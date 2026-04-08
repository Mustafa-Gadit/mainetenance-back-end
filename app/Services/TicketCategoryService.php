<?php

namespace App\Services;

use App\Repositories\Interfaces\TicketCategoryRepositoryInterface;

class TicketCategoryService extends BaseService
{
    public function __construct(TicketCategoryRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
