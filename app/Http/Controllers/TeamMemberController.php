<?php

namespace App\Http\Controllers;

use App\Interfaces\TeamMemberServiceInterface;
use Illuminate\Http\Request;

class TeamMemberController
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected TeamMemberServiceInterface $teamMemberService
    )
    {}

    public function index(Request $request)
    {
        $filters = $request->only(['search']);
        $members = $this->teamMemberService->getMembers($filters, 10);

        return view('team-members.index', compact('members', 'filters'));
    }

    public function show(int $id)
    {
        $member = $this->teamMemberService->getMember($id);

        return view('team-members.show', compact('member'));
    }
}
