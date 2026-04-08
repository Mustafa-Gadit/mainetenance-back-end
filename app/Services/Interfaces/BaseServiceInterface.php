<?php

namespace App\Services\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BaseServiceInterface
{
    public function getAll(array $columns = ['*'], array $relations = []): Collection;
    public function getPaginated(int $perPage = 15, array $columns = ['*'], array $relations = []): LengthAwarePaginator;
    public function getById(int $id, array $columns = ['*'], array $relations = []): Model;
    public function create(array $data): Model;
    public function update(int $id, array $data): Model;
    public function delete(int $id): bool;
}
