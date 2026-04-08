<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Repositories\Interfaces\AssetRepositoryInterface;

class AssetRepository extends BaseRepository implements AssetRepositoryInterface
{
    public function __construct(Asset $asset)
    {
        parent::__construct($asset);
    }
}
