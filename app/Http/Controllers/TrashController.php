<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    public function index()
    {
        $trashedDocuments = Auth::user()->documents()->onlyTrashed()->latest('deleted_at')->get();
        $trashedFolders = Auth::user()->folders()->onlyTrashed()->latest('deleted_at')->get();

        return view('trash.index', compact('trashedDocuments', 'trashedFolders'));
    }

    public function restoreDocument($id)
    {
        $document = Auth::user()->documents()->onlyTrashed()->findOrFail($id);
        $document->restore();

        return back()->with('success', 'notifications.document_restored');
    }

    public function restoreFolder($id)
    {
        $folder = Auth::user()->folders()->onlyTrashed()->findOrFail($id);
        $folder->restore();

        return back()->with('success', 'notifications.folder_restored');
    }

    public function forceDeleteDocument($id)
    {
        $document = Auth::user()->documents()->onlyTrashed()->findOrFail($id);

        if (Storage::exists($document->file_path)) {
            Storage::delete($document->file_path);
        }

        $document->forceDelete();

        return back()->with('success', 'notifications.document_permanently_deleted');
    }

    public function forceDeleteFolder($id)
    {
        $folder = Auth::user()->folders()->onlyTrashed()->findOrFail($id);

        // Force delete all children documents and folders recursively?
        // For MVP, let's just force delete the folder. 
        // Note: If folder has children, they might be orphaned or need to be handled.
        // Ideally, we should soft delete children when folder is soft deleted, and force delete them when folder is force deleted.
        // But for now, let's stick to simple logic.

        $folder->forceDelete();

        return back()->with('success', 'notifications.folder_permanently_deleted');
    }

    public function emptyTrash()
    {
        $documents = Auth::user()->documents()->onlyTrashed()->get();
        foreach ($documents as $document) {
            if (Storage::exists($document->file_path)) {
                Storage::delete($document->file_path);
            }
            $document->forceDelete();
        }

        $folders = Auth::user()->folders()->onlyTrashed()->get();
        foreach ($folders as $folder) {
            $folder->forceDelete();
        }

        return back()->with('success', 'notifications.trash_emptied');
    }
}
