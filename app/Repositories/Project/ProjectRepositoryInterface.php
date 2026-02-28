<?php

namespace App\Repositories\Project;

interface ProjectRepositoryInterface
{
    public function getAllForTeam($teamId);
    public function create(array $data);
    public function findById($id, $teamId);
    public function update($id, array $data);
    public function delete($id, $teamId);
}
