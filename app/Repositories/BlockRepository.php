<?php

namespace App\Repositories;

use App\Models\Block;
use App\Repositories\Interfaces\BlockRepositoryInterface;

class BlockRepository extends BaseRepository implements BlockRepositoryInterface
{
    public function __construct(Block $block)
    {
        parent::__construct($block);
    }
}
