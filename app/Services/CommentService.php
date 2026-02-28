<?php

namespace App\Services;

use App\Repositories\Comments\CommentRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class CommentService
{
    protected $repo;

    public function __construct(CommentRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function getForTask($taskId)
    {
        return $this->repo->getForTask($taskId, Auth::user()->team_id);
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'content' => 'required|string'
        ]);

        $data['user_id'] = Auth::id();

        return $this->repo->create($data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id, Auth::user()->team_id);
    }
}
