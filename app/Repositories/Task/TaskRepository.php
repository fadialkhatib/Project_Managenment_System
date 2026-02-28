<?php

namespace App\Repositories\Task;

use App\Models\Task;

class TaskRepository implements TaskRepositoryInterface
{
    public function getAllForProject($projectId, $teamId)
    {
        return Task::where('project_id', $projectId)
            ->whereHas('project', function ($q) use ($teamId) {
                $q->where('team_id', $teamId);
            })
            ->with(['assignedTo', 'creator'])
            ->latest()
            ->get();
    }

    public function create(array $data)
    {
        return Task::create($data);
    }

    public function findById($id, $teamId)
    {
        return Task::where('id', $id)
            ->whereHas('project', function ($q) use ($teamId) {
                $q->where('team_id', $teamId);
            })
            ->with(['comments.user', 'attachments'])
            ->firstOrFail();
    }

    public function update($id, array $data, $teamId)
    {
        $task = $this->findById($id, $teamId);
        $task->update($data);
        return $task;
    }

    public function delete($id, $teamId)
    {
        $task = $this->findById($id, $teamId);
        return $task->delete();
    }

    public function changeStatus($id, $status, $teamId)
    {
        $task = $this->findById($id, $teamId);
        $task->update(['status' => $status]);
        return $task;
    }

    public function assignUser($id, $userId, $teamId)
    {
        $task = $this->findById($id, $teamId);
        $task->update(['assigned_to' => $userId]);
        return $task;
    }
}
