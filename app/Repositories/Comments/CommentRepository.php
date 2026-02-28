<?php

namespace App\Repositories\Comments;

use App\Models\Comment;
use App\Repositories\Comments\CommentRepositoryInterface;

class CommentRepository implements CommentRepositoryInterface
{
    public function getForTask($taskId, $teamId)
    {
        return Comment::where('task_id', $taskId)
            ->whereHas('task.project', function ($q) use ($teamId) {
                $q->where('team_id', $teamId);
            })
            ->with('user')
            ->latest()
            ->get();
    }

    public function create(array $data)
    {
        return Comment::create($data);
    }

    public function delete($id, $teamId)
    {
        $comment = Comment::where('id', $id)
            ->whereHas('task.project', function ($q) use ($teamId) {
                $q->where('team_id', $teamId);
            })
            ->firstOrFail();

        return $comment->delete();
    }
}
