<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index($projectId)
    {
        return response()->json(
            $this->service->index($projectId)
        );
    }

    public function store(Request $request)
    {
        $task = $this->service->store($request);

        return response()->json([
            'message' => 'Task created successfully',
            'task' => $task
        ], 201);
    }

    public function show($id)
    {
        return response()->json(
            $this->service->show($id)
        );
    }

    public function update(Request $request, $id)
    {
        $task = $this->service->update($request, $id);

        return response()->json([
            'message' => 'Task updated successfully',
            'task' => $task
        ]);
    }

    public function destroy($id)
    {
        $this->service->destroy($id);

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }

    public function changeStatus(Request $request, $id)
    {
        $task = $this->service->changeStatus($request, $id);

        return response()->json([
            'message' => 'Status updated successfully',
            'task' => $task
        ]);
    }

    public function assignUser(Request $request, $id)
    {
        $task = $this->service->assignUser($request, $id);

        return response()->json([
            'message' => 'User assigned successfully',
            'task' => $task
        ]);
    }
}
