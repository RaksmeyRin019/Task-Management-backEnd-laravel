<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\User;

interface TeamMemberServiceInterface
{
    public function getMembers(
        array $filters =[],
        int $perPage = 10
    ): LengthAwarePaginator;

    public function getMember(int $id): ?User;
}