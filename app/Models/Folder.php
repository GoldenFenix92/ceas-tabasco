<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Folder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'parent_id',
        'name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function sharedWith()
    {
        return $this->belongsToMany(User::class, 'folder_shares');
    }

    /**
     * Get the total size of all documents in this folder (including subfolders).
     */
    public function getTotalSizeAttribute()
    {
        $size = $this->documents()->sum('size');

        // Add sizes from all subfolders recursively
        foreach ($this->children as $child) {
            $size += $child->total_size;
        }

        return $size;
    }

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }
}
