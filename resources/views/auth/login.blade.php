<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Arsipku DMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="login-card">
        <div class="login-brand">
            <span class="brand-mark">A</span>
            <div><strong>Arsipku</strong><small>DOCUMENT SYSTEM</small></div>
        </div>
        <div class="login-heading">
            <span class="eyebrow">YAYASAN PENDIDIKAN</span>
            <h1>Selamat datang kembali</h1>
            <p>Masuk untuk mengelola arsip dokumen Anda.</p>
        </div>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('login.store') }}" class="login-form">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<span class="form-error">{{ $message }}</span>@enderror
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<span class="form-error">{{ $message }}</span>@enderror
            <label class="remember"><input name="remember" type="checkbox" value="1"> Ingat saya</label>
            <button class="btn btn-dark login-submit" type="submit">Masuk ke dashboard</button>
        </form>
    </main>
</body>
</html>
