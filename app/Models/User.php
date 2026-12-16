<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'role_id',
        'status', 'failed_login_attempts', 'locked_until', 'last_login_at'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'locked_until' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }

    public function hasPermission(string $moduleKey, string $action = 'view'): bool
    {
        if ($this->role?->slug === 'administrator') {
            return true;
        }

        $permission = $this->role?->permissions()
            ->where('module_key', $moduleKey)
            ->first();

        if (!$permission) return false;

        return match ($action) {
            'view'   => (bool) $permission->can_view,
            'create' => (bool) $permission->can_create,
            'update' => (bool) $permission->can_update,
            'delete' => (bool) $permission->can_delete,
            default  => false,
        };
    }
}