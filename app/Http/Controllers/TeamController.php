<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TeamService;

class TeamController extends Controller
{
    protected $service;

    public function __construct(TeamService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        return response()->json(
            $this->service->create($request),
            201
        );
    }

    public function members($teamId)
    {
        return response()->json(
            $this->service->getMembers($teamId)
        );
    }

    public function addMember(Request $request, $teamId)
    {
        $this->service->addMember($request, $teamId);

        return response()->json(['message' => 'Member added successfully']);
    }

    public function removeMember($teamId, $userId)
    {
        $this->service->removeMember($teamId, $userId);

        return response()->json(['message' => 'Member removed successfully']);
    }
}
