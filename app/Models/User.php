<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'enabled',
        'profile_photo_path',
        'trash_retention_days',
        'storage_limit_mb',
        'role_id',
        'role_level',
        'categoria',
        'funciones',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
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
            'enabled' => 'boolean',
        ];
    }
    /**
     * Get the documents for the user.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function sharedDocuments()
    {
        return $this->belongsToMany(Document::class, 'document_shares');
    }

    public function folders()
    {
        return $this->hasMany(Folder::class);
    }

    public function sharedFolders()
    {
        return $this->belongsToMany(Folder::class, 'folder_shares');
    }

    /**
     * Get the role of the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the direct permissions of the user.
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')
            ->withPivot('granted')
            ->withTimestamps();
    }

    /**
     * Get all permissions (from role + direct permissions).
     */
    public function getAllPermissions()
    {
        $rolePermissions = $this->role ? $this->role->permissions : collect();
        $directPermissions = $this->permissions()->wherePivot('granted', true)->get();
        $revokedPermissions = $this->permissions()->wherePivot('granted', false)->pluck('permissions.id');

        // Combine role permissions with direct permissions, excluding revoked ones
        return $rolePermissions
            ->merge($directPermissions)
            ->filter(function ($permission) use ($revokedPermissions) {
                return !$revokedPermissions->contains($permission->id);
            })
            ->unique('id');
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission($permission)
    {
        // Admin user has all permissions
        if ($this->email === 'admin@submsap.com') {
            return true;
        }

        if (is_string($permission)) {
            return $this->getAllPermissions()->contains('name', $permission);
        }

        return $this->getAllPermissions()->contains('id', $permission->id);
    }

    /**
     * Check if user has sufficient level.
     */
    public function hasLevel($level)
    {
        return $this->role_level >= $level;
    }

    /**
     * Give permission to user.
     */
    public function givePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->firstOrFail();
        }

        return $this->permissions()->syncWithoutDetaching([
            $permission->id => ['granted' => true]
        ]);
    }

    /**
     * Revoke permission from user.
     */
    public function revokePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->firstOrFail();
        }

        return $this->permissions()->syncWithoutDetaching([
            $permission->id => ['granted' => false]
        ]);
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions)
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has all of the given permissions.
     */
    public function hasAllPermissions(array $permissions)
    {
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get storage limit in KB.
     */
    public function getStorageLimitInKB()
    {
        return ($this->storage_limit_mb ?? 51200) * 1024;
    }

    /**
     * Get storage used in MB.
     */
    public function getStorageUsedInMB()
    {
        return $this->documents()->sum('size') / 1024; // KB to MB
    }

    /**
     * Get storage usage percentage.
     */
    public function getStoragePercentage()
    {
        $limit = $this->getStorageLimitInKB();
        $used = $this->documents()->sum('size');
        return $limit > 0 ? ($used / $limit) * 100 : 0;
    }

    /**
     * Check if user has storage available.
     */
    public function hasStorageAvailable($sizeInKB)
    {
        $limit = $this->getStorageLimitInKB();
        $used = $this->documents()->sum('size');
        return ($used + $sizeInKB) <= $limit;
    }
}
