<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'file_path',
        'mime_type',
        'size',
        'folder_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sharedWith()
    {
        return $this->belongsToMany(User::class, 'document_shares');
    }

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    /**
     * Get the Bootstrap icon class based on mime type.
     */
    public function getIconAttribute()
    {
        $mime = $this->mime_type;

        if (str_contains($mime, 'image'))
            return 'bi-file-earmark-image';
        if (str_contains($mime, 'pdf'))
            return 'bi-file-earmark-pdf';
        if (str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet') || str_contains($mime, 'xls'))
            return 'bi-file-earmark-excel';
        if (str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation') || str_contains($mime, 'ppt'))
            return 'bi-file-earmark-ppt';
        if (str_contains($mime, 'word') || str_contains($mime, 'msword'))
            return 'bi-file-earmark-word';
        if (str_contains($mime, 'text') || str_contains($mime, 'plain'))
            return 'bi-file-earmark-text';
        if (str_contains($mime, 'zip') || str_contains($mime, 'compressed') || str_contains($mime, 'rar'))
            return 'bi-file-earmark-zip';

        return 'bi-file-earmark';
    }

    /**
     * Get the Bootstrap text color class based on mime type.
     */
    public function getColorAttribute()
    {
        $mime = $this->mime_type;

        if (str_contains($mime, 'image'))
            return 'text-info';
        if (str_contains($mime, 'pdf'))
            return 'text-danger';
        if (str_contains($mime, 'excel') || str_contains($mime, 'spreadsheet') || str_contains($mime, 'xls'))
            return 'text-success';
        if (str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation') || str_contains($mime, 'ppt'))
            return 'text-warning';
        if (str_contains($mime, 'word') || str_contains($mime, 'msword'))
            return 'text-primary';
        if (str_contains($mime, 'text') || str_contains($mime, 'plain'))
            return 'text-secondary';

        return 'text-muted';
    }

    /**
     * Check if the document is viewable in browser.
     */
    public function getIsViewableAttribute()
    {
        $mime = $this->mime_type;
        // Allow images, pdfs, and text files
        return str_contains($mime, 'image') ||
            str_contains($mime, 'pdf') ||
            str_contains($mime, 'text') ||
            str_contains($mime, 'plain');
    }

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }
}
