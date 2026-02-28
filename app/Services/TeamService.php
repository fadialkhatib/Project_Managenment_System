<?php

namespace App\Services;

use App\Repositories\Team\TeamRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Team;

class TeamService
{
    protected $repo;

    public function __construct(TeamRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $data['owner_id'] = Auth::id();

        $team = $this->repo->create($data);

        // إضافة المالك كعضو
        $this->repo->addMember($team->id, Auth::id(), 'owner');

        // تحديث المستخدم ليصبح ضمن الفريق
        Auth::user()->update(['team_id' => $team->id]);

        return $team;
    }

    public function addMember(Request $request, $teamId)
    {
        $team = Team::findOrFail($teamId);

        Gate::authorize('addMember', $team);

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'nullable|string'
        ]);

        return $this->repo->addMember($teamId, $data['user_id'], $data['role'] ?? 'member');
    }

    public function removeMember($teamId, $userId)
    {
        $team = Team::findOrFail($teamId);

        Gate::authorize('removeMember', $team);

        return $this->repo->removeMember($teamId, $userId);
    }

    public function getMembers($teamId)
    {
        return $this->repo->getMembers($teamId);
    }
}
