<?php

namespace App\Interfaces;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TaskRepositoryInterface
{
    public function paginateForUser(
        int $userId,
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator;

    public function findForUser(int $id, int $userId): ?Task;

    public function create(array $data): Task;

    public function update(Task $task, array $data): Task;

    public function delete(Task $task): bool;
}