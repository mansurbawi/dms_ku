@extends('layouts.app')
@section('heading', 'Dokumen')
@section('content')
<div class="page-top">
    <div><p>Kelola folder dan dokumen arsip organisasi.</p></div>
</div>

<div class="folder-actions card">
    <form method="POST" action="{{ route('documents.folders.store') }}" class="inline-form">
        @csrf
        <input name="name" placeholder="Nama folder baru" value="{{ old('name') }}" required>
        <button class="btn btn-dark" type="submit">＋ Buat Folder</button>
    </form>
    @error('name')<small class="error">{{ $message }}</small>@enderror
</div>

<section class="card folder-section">
    <div class="card-head">
        <div><h3>Folder Arsip</h3><p>Pilih folder untuk melihat dokumen dan subfolder di dalamnya.</p></div>
    </div>
    <div class="folder-grid">
        @forelse($folders as $folder)
            <div class="folder-card">
                <a class="folder-card-link" href="{{ route('folders.show', $folder) }}">
                    <span class="folder-card-icon">▰</span>
                    <span><b>{{ $folder->name }}</b><small>{{ $folder->children_count }} subfolder · {{ $folder->documents_count }} dokumen</small></span>
                    <span>›</span>
                </a>
                <form method="POST" action="{{ route('folders.destroy', $folder) }}" onsubmit="return confirm('Hapus folder ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="folder-delete" type="submit" title="Hapus folder">×</button>
                </form>
            </div>
        @empty
            <p class="empty">Belum ada folder arsip.</p>
        @endforelse
    </div>
</section>
@endsection
