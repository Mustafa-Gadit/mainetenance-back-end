<?php

namespace App\Services;

use App\Repositories\Interfaces\EmployeeProfileRepositoryInterface;

class EmployeeProfileService extends BaseService
{
    public function __construct(EmployeeProfileRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
