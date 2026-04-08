<?php

namespace App\Repositories;

use App\Models\TicketCategory;
use App\Repositories\Interfaces\TicketCategoryRepositoryInterface;

class TicketCategoryRepository extends BaseRepository implements TicketCategoryRepositoryInterface
{
    public function __construct(TicketCategory $category)
    {
        parent::__construct($category);
    }
}
