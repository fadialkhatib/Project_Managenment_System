<?php

namespace App\Repositories\Attachment;

use App\Models\Attachment;
use Illuminate\Support\Facades\Storage;

class AttachmentRepository implements AttachmentRepositoryInterface
{
    public function store(array $data)
    {
        return Attachment::create($data);
    }

    public function delete($id, $teamId)
    {
        $attachment = Attachment::where('id', $id)
            ->whereHas('task.project', function ($q) use ($teamId) {
                $q->where('team_id', $teamId);
            })
            ->firstOrFail();

        Storage::delete($attachment->path);

        return $attachment->delete();
    }

    public function getForTask($taskId, $teamId)
    {
        return Attachment::where('task_id', $taskId)
            ->whereHas('task.project', function ($q) use ($teamId) {
                $q->where('team_id', $teamId);
            })
            ->get();
    }
}
