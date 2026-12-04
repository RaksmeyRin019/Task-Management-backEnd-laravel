<?php

namespace App\Interfaces;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TeamMemberRepositoryInterface
{
    public function paginateMembers(
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator;

    public function findMember(int $id): ?User;
}