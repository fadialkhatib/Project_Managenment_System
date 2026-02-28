<?php

namespace App\Repositories\Attachment;

interface AttachmentRepositoryInterface
{
    public function store(array $data);
    public function delete($id, $teamId);
    public function getForTask($taskId, $teamId);
}
