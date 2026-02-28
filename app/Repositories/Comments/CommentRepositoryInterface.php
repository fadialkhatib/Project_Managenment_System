<?php

namespace App\Repositories\Comments;

interface CommentRepositoryInterface
{
    public function getForTask($taskId, $teamId);
    public function create(array $data);
    public function delete($id, $teamId);
}
