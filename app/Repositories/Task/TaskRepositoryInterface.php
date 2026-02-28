<?php

namespace App\Repositories\Task;

interface TaskRepositoryInterface
{
    public function getAllForProject($projectId, $teamId);
    public function create(array $data);
    public function findById($id, $teamId);
    public function update($id, array $data, $teamId);
    public function delete($id, $teamId);
    public function changeStatus($id, $status, $teamId);
    public function assignUser($id, $userId, $teamId);
}
