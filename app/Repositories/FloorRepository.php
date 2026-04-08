<?php

namespace App\Repositories;

use App\Models\Floor;
use App\Repositories\Interfaces\FloorRepositoryInterface;

class FloorRepository extends BaseRepository implements FloorRepositoryInterface
{
    public function __construct(Floor $floor)
    {
        parent::__construct($floor);
    }
}
