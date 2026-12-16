<?php

namespace App\Http\Controllers;

use App\Models\Disposition;
use App\Models\Document;
use App\Services\DispositionService;
use Illuminate\Http\Request;

class DispositionController extends Controller
{
    public function store(Request $request, Document $document, DispositionService $service)
    {
        $data = $request->validate(['to_user_id' => ['required', 'exists:users,id'], 'instruction' => ['required', 'string'], 'note' => ['nullable', 'string'], 'due_date' => ['nullable', 'date']]);
        $service->create($document, $data, $request->user()?->id ?? 0);

        return back()->with('success', 'Disposisi berhasil dibuat.');
    }

    public function complete(Disposition $disposition, DispositionService $service)
    {
        $service->complete($disposition);

        return back()->with('success', 'Disposisi ditandai selesai.');
    }
}
