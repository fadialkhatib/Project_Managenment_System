<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Team;

class TeamPolicy
{
    public function manageTeam(User $user, Team $team)
    {
        return $user->isAdmin($team->id);
    }

    public function removeMember(User $user, Team $team)
    {
        return $user->isOwner($team->id);
    }

    public function addMember(User $user, Team $team)
    {
        return $user->isAdmin($team->id);
    }
}
