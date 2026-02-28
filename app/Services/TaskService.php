<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Task\TaskRepositoryInterface;
use App\Notifications\TaskCreatedNotification;
use App\Notifications\TaskStatusChanged;

class TaskService
{
    protected $repo;

    public function __construct(TaskRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index($projectId)
    {
        return $this->repo->getAllForProject($projectId, Auth::user()->team_id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $data['created_by'] = Auth::id();
        $data['team_id'] = Auth::user()->team_id;

        $task =  $this->repo->create($data);
        foreach ($task->project->team->members as $member) {
            $member->notify(new TaskCreatedNotification($task));
        }

        return $task;
    }

    public function show($id)
    {
        return $this->repo->findById($id, Auth::user()->team_id);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|in:low,medium,high',
            'due_date' => 'nullable|date',
            'assigned_to' => 'nullable|exists:users,id'
        ]);

        $data['team_id'] = Auth::user()->team_id;

        return $this->repo->update($id, $data, Auth::user()->team_id);
    }

    public function destroy($id)
    {
        return $this->repo->delete($id, Auth::user()->team_id);
    }

    public function changeStatus(Request $request, $id)
    {
        $task = $this->repo->findById($id, Auth::user()->team_id);

        if (!Auth::user()->isAdmin($task->project->team_id)) {
            abort(403, 'You do not have permission to change task status.');
        }

        $data = $request->validate([
            'status' => 'required|in:todo,in_progress,done'
        ]);

        foreach ($task->project->team->members as $member) {
            $member->notify(new TaskStatusChanged($task, $data['status']));
        }

        return $this->repo->changeStatus($id, $data['status'], Auth::user()->team_id);
    }

    public function assignUser(Request $request, $id)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        return $this->repo->assignUser($id, $data['user_id'], Auth::user()->team_id);
    }
}
