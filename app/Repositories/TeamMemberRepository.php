<?php

namespace App\Repositories;

use App\Interfaces\TeamMemberRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TeamMemberRepository implements TeamMemberRepositoryInterface
{
    public function paginateMembers(
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator {
        return User::query()
            ->withCount('projects')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findMember(int $id): ?User
    {
        return User::query()
            ->withCount('projects')
            ->with([
                'projects' => function ($query) {
                    $query->withCount('tasks');
                },
            ])
            ->find($id);
    }
}