<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Arsipku DMS' }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="brand"><span class="brand-mark">A</span><div><strong>Arsipku</strong><small>DOCUMENT SYSTEM</small></div></div>
        <nav>
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">⌂ <span>Dashboard</span></a>
            <a class="{{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">▤ <span>Dokumen</span></a>
            @foreach($archiveFolders as $archiveFolder)
                @include('layouts.partials.folder-nav-item', ['folder' => $archiveFolder, 'level' => 0])
            @endforeach
            <div class="nav-label">ADMINISTRASI</div>
            <a href="#">▦ <span>Kategori</span></a><a href="#">◫ <span>Unit Kerja</span></a><a href="#">⚙ <span>Pengaturan</span></a>
        </nav>
        <div class="sidebar-foot"><div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div><div><b>{{ auth()->user()->name }}</b><small>{{ str_replace('_', ' ', ucfirst(auth()->user()->role)) }}</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-btn" type="submit" title="Keluar">↪</button></form></div>
    </aside>
    <main class="main"><header><div><span class="eyebrow">YAYASAN PENDIDIKAN</span><h1>@yield('heading', 'Dashboard')</h1></div><div class="header-actions"><button class="icon-btn">⌕</button><button class="icon-btn">♢</button><div class="avatar">SA</div></div></header>
        @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="flash error-flash">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
</div>
</body></html>
