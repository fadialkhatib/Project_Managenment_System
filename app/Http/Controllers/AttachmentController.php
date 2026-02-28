<?php

namespace App\Http\Controllers;

use App\Services\AttachmentService;
use Illuminate\Http\Request;


class AttachmentController extends Controller
{
    protected $service;

    public function __construct(AttachmentService $service)
    {
        $this->service = $service;
    }

    public function index($taskId)
    {
        return response()->json(
            $this->service->getForTask($taskId)
        );
    }

    public function store(Request $request)
    {
        $attachment = $this->service->upload($request);

        return response()->json([
            'message' => 'File uploaded successfully',
            'attachment' => $attachment
        ], 201);
    }

    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Attachment deleted successfully'
        ]);
    }
}
