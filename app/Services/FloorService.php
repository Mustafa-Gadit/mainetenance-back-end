<?php

namespace App\Services;

use App\Repositories\Interfaces\FloorRepositoryInterface;

class FloorService extends BaseService
{
    public function __construct(FloorRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
