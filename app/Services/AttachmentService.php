<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Attachment\AttachmentRepositoryInterface;

class AttachmentService
{
    protected $repo;

    public function __construct(AttachmentRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function upload(Request $request)
    {
        $data = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'file' => 'required|file|mimes:jpg,png,pdf,docx,xlsx,zip|max:10240'
        ]);

        $file = $request->file('file');

        $path = $file->store('attachments/task_' . $data['task_id']);

        $attachmentData = [
            'task_id' => $data['task_id'],
            'file_name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ];

        return $this->repo->store($attachmentData);
    }

    public function delete($id)
    {
        return $this->repo->delete($id, Auth::user()->team_id);
    }

    public function getForTask($taskId)
    {
        return $this->repo->getForTask($taskId, Auth::user()->team_id);
    }
}
