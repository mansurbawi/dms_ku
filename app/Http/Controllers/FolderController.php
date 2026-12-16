<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FolderController extends Controller
{
    public function index(): View
    {
        $folders = Folder::query()
            ->whereNull('parent_id')
            ->withCount(['documents', 'children'])
            ->with('childrenRecursive')
            ->orderBy('name')
            ->get();

        return view('documents.index', compact('folders'));
    }

    public function show(Folder $folder): View
    {
        $folder->load([
            'parent',
            'children' => fn ($query) => $query->withCount('documents'),
            'documents' => fn ($query) => $query->with(['category', 'unit'])->latest(),
        ]);

        return view('folders.show', compact('folder'));
    }

    public function storeChild(Request $request, Folder $folder): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $suffix = 2;

        while (Folder::where('parent_id', $folder->id)->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        $child = $folder->children()->create([
            'unit_id' => $folder->unit_id,
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()->route('folders.show', $child)->with('success', 'Folder berhasil dibuat.');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $suffix = 2;

        while (Folder::whereNull('parent_id')->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix++;
        }

        Folder::create([
            'unit_id' => $request->user()->unit_id,
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()->route('documents.index')->with('success', 'Folder berhasil dibuat.');
    }

    public function destroy(Folder $folder): RedirectResponse
    {
        if ($folder->children()->exists() || $folder->documents()->exists()) {
            return back()->with('error', 'Folder tidak dapat dihapus karena masih berisi dokumen atau subfolder.');
        }

        $folder->delete();

        return redirect()->route('documents.index')->with('success', 'Folder berhasil dihapus.');
    }
}
