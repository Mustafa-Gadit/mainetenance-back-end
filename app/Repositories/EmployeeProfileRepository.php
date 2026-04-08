<?php

namespace App\Repositories;

use App\Models\EmployeeProfile;
use App\Repositories\Interfaces\EmployeeProfileRepositoryInterface;

class EmployeeProfileRepository extends BaseRepository implements EmployeeProfileRepositoryInterface
{
    public function __construct(EmployeeProfile $employeeProfile)
    {
        parent::__construct($employeeProfile);
    }
}
