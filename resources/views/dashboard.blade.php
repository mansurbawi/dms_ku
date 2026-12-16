@extends('layouts.app')
@section('heading','Dashboard')
@section('content')
<div class="welcome"><div><h2>Selamat pagi, Administrator.</h2><p>Berikut ringkasan aktivitas pengelolaan dokumen hari ini.</p></div><a class="btn btn-dark" href="{{ route('documents.create') }}">＋ Upload Dokumen</a></div>
<div class="stats">
@foreach([['Total Dokumen',$stats['documents'],'▤','blue'],['Dokumen Aktif',$stats['published'],'✓','green'],['Kategori',$stats['categories'],'◫','orange'],['Unit Kerja',$stats['units'],'⌂','purple']] as [$label,$value,$icon,$color])
<div class="stat"><div class="stat-icon {{ $color }}">{{ $icon }}</div><div><small>{{ $label }}</small><strong>{{ number_format($value) }}</strong><span class="trend">↑ 12.5% <i>vs bulan lalu</i></span></div></div>
@endforeach
</div>
<div class="grid-2"><section class="card"><div class="card-head"><div><h3>Dokumen Terbaru</h3><p>Dokumen yang baru ditambahkan</p></div><a href="{{ route('documents.index') }}">Lihat semua →</a></div><div class="table-wrap"><table><thead><tr><th>Nama Dokumen</th><th>Kategori</th><th>Unit</th><th>Status</th></tr></thead><tbody>
@forelse($recentDocuments as $doc)<tr><td><a class="doc-name" href="{{ route('documents.show',$doc) }}"><span class="file-icon">▤</span><span>{{ $doc->title }}<small>{{ $doc->original_name }}</small></span></a></td><td>{{ $doc->category?->name ?? 'Umum' }}</td><td>{{ $doc->unit?->name ?? 'Yayasan' }}</td><td><span class="badge {{ ($doc->status->value) }}">{{ ucfirst($doc->status->value) }}</span></td></tr>@empty<tr><td colspan="4" class="empty">Belum ada dokumen.</td></tr>@endforelse
</tbody></table></div></section><section class="card"><div class="card-head"><div><h3>Aktivitas Terbaru</h3><p>Riwayat aktivitas sistem</p></div><a href="#">Lihat log →</a></div><div class="activity-list">@forelse($activities as $activity)<div class="activity"><span class="activity-dot"></span><div><b>{{ ucfirst($activity->action) }}</b><p>{{ $activity->user?->name ?? 'Sistem' }} · {{ $activity->created_at->diffForHumans() }}</p></div></div>@empty<p class="empty">Belum ada aktivitas.</p>@endforelse</div></section></div>
@endsection

