<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'team_id',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }
    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
    public function projects()
    {
        return $this->hasMany(Project::class, 'created_by');
    }
    public function tasks()
    {
        return $this->hasMany(Task::class, 'created_by');
    }
    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }
    public function currentTeam()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function roleInTeam($teamId)
    {
        return $this->teams()
            ->where('team_id', $teamId)
            ->first()
            ->pivot
            ->role ?? null;
    }

    public function isOwner($teamId)
    {
        return $this->roleInTeam($teamId) === 'owner';
    }

    public function isAdmin($teamId)
    {
        return in_array($this->roleInTeam($teamId), ['owner', 'admin']);
    }
}
