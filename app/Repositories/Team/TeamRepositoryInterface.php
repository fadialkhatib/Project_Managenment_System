<?php

namespace App\Repositories\Team;

interface TeamRepositoryInterface
{
    public function create(array $data);
    public function addMember($teamId, $userId, $role);
    public function removeMember($teamId, $userId);
    public function getMembers($teamId);
}
