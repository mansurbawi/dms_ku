<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\Folder;
use App\Models\Unit;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct(private readonly DocumentService $documents) {}

    public function index(Request $request)
    {
        $documents = Document::with(['category', 'classification', 'unit'])
            ->when($request->q, fn ($q, $value) => $q->where(fn ($query) => $query->where('title', 'like', "%{$value}%")->orWhere('document_number', 'like', "%{$value}%")))
            ->when($request->category, fn ($q, $value) => $q->where('category_id', $value))
            ->latest()->paginate(12)->withQueryString();

        return view('documents.index', ['documents' => $documents, 'categories' => Category::where('is_active', true)->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('documents.create', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'classifications' => Classification::orderBy('name')->get(),
            'units' => Unit::where('is_active', true)->orderBy('name')->get(),
            'folders' => Folder::orderBy('name')->get(),
            'selectedFolderId' => $request->integer('folder') ?: null,
        ]);
    }

    public function store(StoreDocumentRequest $request)
    {
        $document = $this->documents->create($request->safe()->except('file'), $request->file('file'), $request->user()?->id, $request->ip());

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function update(UpdateDocumentRequest $request, Document $document)
    {
        $this->authorize('update', $document);
        $this->documents->update($document, $request->validated());

        return redirect()->route('documents.show', $document)->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function show(Document $document)
    {
        $document->load(['category', 'classification', 'unit', 'folder', 'uploader']);

        return view('documents.show', compact('document'));
    }

    public function download(Request $request, Document $document)
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);
        AuditLog::create(['user_id' => $request->user()?->id, 'action' => 'downloaded', 'auditable_type' => Document::class, 'auditable_id' => $document->id, 'ip_address' => $request->ip()]);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
