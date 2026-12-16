@extends('layouts.app')
@section('heading','Detail Dokumen')
@section('content')
<div class="page-top"><p>Informasi lengkap dan metadata dokumen.</p><a href="{{ route('documents.download',$document) }}" class="btn btn-dark">↓ Unduh Dokumen</a></div>
<div class="card detail"><div class="detail-title"><span class="file-icon large">▤</span><div><h2>{{ $document->title }}</h2><p>{{ $document->original_name }} · {{ $document->size_label }}</p></div><span class="badge {{ ($document->status->value) }}">{{ ucfirst($document->status->value) }}</span></div><div class="meta-grid">@foreach([['Nomor Dokumen',$document->document_number ?: '—'],['Kategori',$document->category?->name ?: 'Umum'],['Klasifikasi',$document->classification?->name ?: 'Internal'],['Unit Kerja',$document->unit?->name ?: 'Yayasan'],['Tanggal Dokumen',$document->document_date?->format('d M Y') ?: '—'],['Pengunggah',$document->uploader?->name ?: 'Sistem']] as [$label,$value])<div><small>{{ $label }}</small><strong>{{ $value }}</strong></div>@endforeach</div>@if($document->description)<div class="description"><small>Deskripsi</small><p>{{ $document->description }}</p></div>@endif</div>
@endsection

