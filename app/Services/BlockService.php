<?php

namespace App\Services;

use App\Repositories\Interfaces\BlockRepositoryInterface;

class BlockService extends BaseService
{
    public function __construct(BlockRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
