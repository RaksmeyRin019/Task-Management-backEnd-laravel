<?php

namespace App\Services;

use App\Interfaces\TeamMemberServiceInterface;
use App\Interfaces\TeamMemberRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TeamMemberService implements TeamMemberServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected TeamMemberRepositoryInterface $teamMemberRepository
    )
    {}

    public function getMembers(
        array $filters = [],
        int $perPage = 10
    ): LengthAwarePaginator {
        return $this->teamMemberRepository->paginateMembers($filters, $perPage);
    }

    public function getMember(int $id): User
    {
        return $this->teamMemberRepository->findMember($id) ?? abort(404, 'Team member not found.');
    }
}
