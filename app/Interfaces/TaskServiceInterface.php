<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Task;

interface TaskServiceInterface
{
    public function getTasks(int $userId, array $filters =[]): LengthAwarePaginator;

    public function getTask(int $id, int $userId): Task;

    public function createTask(array $data, int $userId): Task;

    public function updateTask(int $id, array $data, int $userId): Task;

    public function deleteTask(int $id, int $userId): bool;

    public function assignTask(int $taskId, int $assigneeId, int $userId): Task;
}
