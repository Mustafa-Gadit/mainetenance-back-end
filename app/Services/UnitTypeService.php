<?php

namespace App\Services;

use App\Repositories\Interfaces\UnitTypeRepositoryInterface;

class UnitTypeService extends BaseService
{
    public function __construct(UnitTypeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
