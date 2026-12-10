<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ config('app.name', 'SIP-BARANG') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $user = auth()->user();
        $initial = $user ? strtoupper(substr($user->name, 0, 1)) : 'U';
    @endphp
    <div class="app">
        <x-sidebar />

        <div class="main">
            <header class="topbar">
                <div class="crumb">
                    SIP-BARANG / <b>{{ $breadcrumb ?? ($title ?? 'Dashboard') }}</b>
                </div>

                <div class="topright">
                    @if ($user)
                        <div class="userchip" title="{{ $user->email }}">
                            <span class="avatar">{{ $initial }}</span>
                            <div class="umeta">
                                <div class="uname">{{ $user->name }}</div>
                                <div class="urole">{{ $user->roleLabel() }}{{ $user->bidang ? ' • ' . $user->bidang->nama : '' }}</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn secondary small">Keluar</button>
                        </form>
                    @endif
                </div>
            </header>

            <main class="content">
                @if ($errors->any())
                    <div class="alert-error" role="alert">
                        <strong>Terjadi kesalahan validasi:</strong>
                        <ul style="margin: 6px 0 0 16px; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @if (session('success'))
        <div class="toast" data-auto-hide role="status">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="toast error" data-auto-hide role="alert">{{ session('error') }}</div>
    @endif

    @stack('modals')
</body>
</html>
