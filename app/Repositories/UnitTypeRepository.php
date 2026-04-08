<?php

namespace App\Repositories;

use App\Models\UnitType;
use App\Repositories\Interfaces\UnitTypeRepositoryInterface;

class UnitTypeRepository extends BaseRepository implements UnitTypeRepositoryInterface
{
    public function __construct(UnitType $unitType)
    {
        parent::__construct($unitType);
    }
}
