<?php

namespace App\Services;

use App\Repositories\Interfaces\PropertyRepositoryInterface;

class PropertyService extends BaseService
{
    public function __construct(PropertyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
