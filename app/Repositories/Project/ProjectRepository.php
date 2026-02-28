<?php

namespace App\Repositories\Project;

use App\Models\Project;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function getAllForTeam($teamId)
    {
        return Project::where('team_id', $teamId)
            ->with('creator')
            ->latest()
            ->get();
    }

    public function create(array $data)
    {
        return Project::create($data);
    }

    public function findById($id, $teamId)
    {
        return Project::where('id', $id)
            ->where('team_id', $teamId)
            ->with('tasks')
            ->firstOrFail();
    }

    public function update($id, array $data)
    {
        $project = $this->findById($id, $data['team_id']);
        $project->update($data);
        return $project;
    }

    public function delete($id, $teamId)
    {
        $project = $this->findById($id, $teamId);
        return $project->delete();
    }
}
