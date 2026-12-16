<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\Folder;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;

class IncomingLetterController extends Controller
{
    public function index(): RedirectResponse
    {
        $folder = Folder::where('slug', 'surat-masuk')->whereNull('parent_id')->firstOrFail();

        return redirect()->route('folders.show', $folder);
    }

    public function store(StoreDocumentRequest $request, DocumentService $documents)
    {
        $data = $request->safe()->except('file');
        $data['document_number'] ??= 'SM/'.now()->format('YmdHis');
        $data['folder_id'] ??= Folder::where('slug', 'surat-masuk')->whereNull('parent_id')->value('id');
        $document = $documents->create($data, $request->file('file'), $request->user()?->id, $request->ip());

        return redirect()->route('documents.show', $document)->with('success', 'Surat masuk berhasil diregistrasi.');
    }
}
