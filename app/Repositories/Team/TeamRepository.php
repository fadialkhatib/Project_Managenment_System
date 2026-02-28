<?php

namespace App\Repositories\Team;

use App\Models\Team;


class TeamRepository implements TeamRepositoryInterface
{
    public function create(array $data)
    {
        return Team::create($data);
    }

    public function addMember($teamId, $userId, $role)
    {
        $team = Team::findOrFail($teamId);
        return $team->members()->syncWithoutDetaching([$userId => ['role' => $role]]);
    }

    public function removeMember($teamId, $userId)
    {
        $team = Team::findOrFail($teamId);
        return $team->members()->detach($userId);
    }

    public function getMembers($teamId)
    {
        return Team::with('members')->findOrFail($teamId)->members;
    }
}
