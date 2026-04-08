<?php

namespace App\Repositories;

use App\Models\Facility;
use App\Repositories\Interfaces\FacilityRepositoryInterface;

class FacilityRepository extends BaseRepository implements FacilityRepositoryInterface
{
    public function __construct(Facility $facility)
    {
        parent::__construct($facility);
    }
}
