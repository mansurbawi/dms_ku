@extends('layouts.app')
@section('heading', $folder->name)
@section('content')
<div class="page-top">
    <div>
        <p class="breadcrumbs">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if($folder->parent)
                <span>›</span><a href="{{ route('folders.show', $folder->parent) }}">{{ $folder->parent->name }}</a>
            @endif
            <span>›</span>{{ $folder->name }}
        </p>
        <p>Kelola file dan subfolder di dalam folder ini.</p>
    </div>
    <a class="btn btn-dark" href="{{ route('documents.create', ['folder' => $folder->id]) }}">＋ Upload Dokumen</a>
</div>

<div class="folder-actions card">
    <form method="POST" action="{{ route('folders.children.store', $folder) }}" class="inline-form">
        @csrf
        <input name="name" placeholder="Nama subfolder baru" value="{{ old('name') }}" required>
        <button class="btn btn-light" type="submit">＋ Buat Folder</button>
    </form>
    @error('name')<small class="error">{{ $message }}</small>@enderror
</div>

@if($folder->children->isNotEmpty())
    <section class="card folder-section">
        <div class="card-head"><div><h3>Subfolder</h3><p>Folder yang berada di dalam {{ $folder->name }}.</p></div></div>
        <div class="folder-grid">
            @foreach($folder->children as $child)
                <a class="folder-card" href="{{ route('folders.show', $child) }}">
                    <span class="folder-card-icon">▰</span>
                    <span><b>{{ $child->name }}</b><small>{{ $child->documents_count }} dokumen</small></span>
                    <span>›</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

<section class="card folder-section">
    <div class="card-head"><div><h3>Dokumen dalam folder</h3><p>File yang tersimpan langsung di {{ $folder->name }}.</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>Dokumen</th><th>Nomor</th><th>Kategori</th><th>Unit Kerja</th><th>Tanggal</th><th>Status</th><th></th></tr></thead><tbody>
    @forelse($folder->documents as $doc)
        <tr><td><a class="doc-name" href="{{ route('documents.show', $doc) }}"><span class="file-icon">▤</span><span>{{ $doc->title }}<small>{{ $doc->original_name }} · {{ $doc->size_label }}</small></span></a></td><td>{{ $doc->document_number ?: '—' }}</td><td>{{ $doc->category?->name ?: 'Umum' }}</td><td>{{ $doc->unit?->name ?: 'Yayasan' }}</td><td>{{ $doc->document_date?->format('d M Y') ?: '—' }}</td><td><span class="badge {{ $doc->status->value }}">{{ ucfirst($doc->status->value) }}</span></td><td><a href="{{ route('documents.download', $doc) }}" class="download">↓</a></td></tr>
    @empty
        <tr><td colspan="7" class="empty">Belum ada dokumen di folder ini.</td></tr>
    @endforelse
    </tbody></table></div>
</section>
@endsection
