<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CommentService;

class CommentController extends Controller
{
    protected $service;

    public function __construct(CommentService $service)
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
        $comment = $this->service->create($request);

        return response()->json([
            'message' => 'Comment added successfully',
            'comment' => $comment
        ], 201);
    }

    public function destroy($id)
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Comment deleted successfully'
        ]);
    }
}
