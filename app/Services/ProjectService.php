<?php

namespace App\Services;

use App\Repositories\Project\ProjectRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ProjectService
{
    protected $repo;

    public function __construct(ProjectRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getAll()
    {
        return $this->repo->getAllForTeam(Auth::user()->team_id);
    }

    public function create($data)
    {
        $data['team_id'] = Auth::user()->team_id;
        $data['created_by'] = Auth::id();

        return $this->repo->create($data);
    }

    public function getById($id)
    {
        return $this->repo->findById($id, Auth::user()->team_id);
    }

    public function update($id, $data)
    {
        $data['team_id'] = Auth::user()->team_id;

        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        $project = $this->repo->findById($id, Auth::user()->team_id);

        if (!Auth::user()->isAdmin($project->team_id)) {
            abort(403, 'You do not have permission to delete this project.');
        }

        return $this->repo->delete($id, Auth::user()->team_id);
    }
}
