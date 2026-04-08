<?php

namespace App\Services;

use App\Repositories\Interfaces\AssetRepositoryInterface;

class AssetService extends BaseService
{
    public function __construct(AssetRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
