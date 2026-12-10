<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk' }} — {{ config('app.name', 'SIP-BARANG') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="login">
        {{ $slot }}
    </main>

    @if (session('status'))
        <div class="toast" data-auto-hide role="status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="toast error" data-auto-hide role="alert">{{ session('error') }}</div>
    @endif
</body>
</html>
