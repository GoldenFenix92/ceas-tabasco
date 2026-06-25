<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Get root folders (no parent)
        $folders = $user->folders()->whereNull('parent_id')->latest()->get();

        // Get ALL folders for move modal (including nested ones)
        $allFolders = Auth::user()->folders()->latest()->get();

        // Get root documents (no folder)
        $myDocuments = Auth::user()->documents()->whereNull('folder_id')->latest()->get();

        // Get documents shared with user
        $sharedDocuments = Auth::user()->sharedDocuments()->latest()->get();
        // Get folders shared with user
        $sharedFolders = Auth::user()->sharedFolders()->latest()->get();

        $users = User::where('id', '!=', Auth::id())
            ->where('email', '!=', config('app.admin_email'))
            ->where('enabled', true)
            ->get();

        // Calculate storage usage
        $totalStorage = $user->getStorageLimitInKB();
        $usedStorage = $user->documents()->sum('size'); // KB
        $storagePercentage = $user->getStoragePercentage();

        return view('documents.index', compact('folders', 'allFolders', 'myDocuments', 'sharedDocuments', 'sharedFolders', 'users', 'usedStorage', 'totalStorage', 'storagePercentage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $folderId = $request->query('folder');
        return view('documents.create', compact('folderId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,gif,zip,rar|max:10240',
            'folder_id' => 'nullable|exists:folders,id',
        ]);

        $user = Auth::user();
        $fileSize = $request->file('file')->getSize() / 1024; // KB

        if (!$user->hasStorageAvailable($fileSize)) {
            $limitMB = $user->storage_limit_mb ?? 51200;
            $limitGB = number_format($limitMB / 1024, 2);
            return back()->with('error', "No tienes suficiente espacio de almacenamiento. Tu límite es de {$limitGB} GB.");
        }

        // Verify folder ownership if provided
        if ($request->folder_id) {
            $folder = \App\Models\Folder::find($request->folder_id);
            if ($folder->user_id !== $user->id) {
                abort(403, 'No puedes subir archivos a esta carpeta.');
            }
        }

        $file = $request->file('file');
        $path = $file->store('documents');

        $user->documents()->create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'size' => $fileSize,
            'folder_id' => $request->folder_id,
        ]);

        if ($request->folder_id) {
            return redirect()->route('folders.show', $request->folder_id)->with('success', 'notifications.document_uploaded');
        }

        return redirect()->route('documents.index')->with('success', 'notifications.document_uploaded');
    }

    /**
     * Download the specified resource.
     */
    public function download(Document $document)
    {
        $this->authorizeAccess($document);

        if (!Storage::exists($document->file_path)) {
            abort(404, 'El archivo no existe.');
        }

        return Storage::download($document->file_path, $document->title . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION));
    }

    /**
     * View the specified resource inline.
     */
    public function view(Document $document)
    {
        $this->authorizeAccess($document);

        if (!Storage::exists($document->file_path)) {
            abort(404, 'El archivo no existe.');
        }

        $path = Storage::path($document->file_path);
        $mimeType = $document->mime_type;

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $document->title . '"'
        ]);
    }

    /**
     * Share the specified resource with another user.
     */
    public function share(Request $request, Document $document)
    {
        if (Auth::id() !== $document->user_id) {
            abort(403, 'Solo el propietario puede compartir este documento.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->user_id);

        // Check if already shared
        if (!$document->sharedWith()->where('user_id', $user->id)->exists()) {
            $document->sharedWith()->attach($user->id);
            return back()->with('success', 'notifications.document_shared')->with('success_params', json_encode(['name' => $user->name]));
        }

        return back()->with('info', 'notifications.document_already_shared');
    }

    /**
     * Move the specified resource to a folder.
     */
    public function move(Request $request, Document $document)
    {
        // Ensure user owns the document
        if ($document->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'folder_id' => 'nullable|exists:folders,id',
        ]);

        // Verify folder ownership if not null
        if ($request->folder_id) {
            $folder = \App\Models\Folder::find($request->folder_id);
            if ($folder->user_id !== auth()->id()) {
                abort(403);
            }
        }

        $document->update(['folder_id' => $request->folder_id]);

        return back()->with('success', 'notifications.document_moved');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        if (Auth::id() !== $document->user_id && Auth::user()->email !== config('app.admin_email')) {
            abort(403);
        }

        if (Storage::exists($document->file_path)) {
            Storage::delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'notifications.document_deleted');
    }

    /**
     * View the specified resource via signed URL (publicly accessible with signature).
     */
    public function publicView(Request $request, Document $document)
    {
        if (!$request->hasValidSignature()) {
            abort(403);
        }

        if (!Storage::exists($document->file_path)) {
            abort(404, 'El archivo no existe.');
        }

        $path = Storage::path($document->file_path);
        $mimeType = $document->mime_type;

        return response()->file($path, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $document->title . '"'
        ]);
    }

    /**
     * Check authorization for accessing document
     */
    private function authorizeAccess(Document $document)
    {
        $userId = Auth::id();

        // Owner
        if ($document->user_id === $userId) {
            return true;
        }

        if (Auth::user()->email === config('app.admin_email')) {
            return true;
        }

        // Shared with user
        if ($document->sharedWith()->where('user_id', $userId)->exists()) {
            return true;
        }

        abort(403, 'No tienes permiso para ver este documento.');
    }
}
