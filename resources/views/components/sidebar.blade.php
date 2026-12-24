@php
    $user = auth()->user();
    $role = $user?->roleValue();
    $isBagianAset = $role === \App\Enums\UserRole::BagianAset->value;
    $isAdminBidang = $role === \App\Enums\UserRole::AdminBidang->value;
    $isKepala = $role === \App\Enums\UserRole::KepalaBagianAset->value;
@endphp

<aside class="sidebar" aria-label="Navigasi Utama">
    <div class="brand">
        <div class="logo">SB</div>
        <div>
            <b>SIP-BARANG</b>
            <small>Persediaan &amp; Distribusi</small>
        </div>
    </div>

    <div class="navlabel">Menu Utama</div>
    <nav class="nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="ico">▦</span>
            <span class="label">{{ $isKepala ? 'Dashboard Monitoring' : 'Dashboard' }}</span>
        </a>

        @if ($isBagianAset)
            <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <span class="ico">▤</span>
                <span class="label">Master Barang</span>
            </a>
            <a href="{{ route('referensi.index') }}" class="{{ request()->routeIs('referensi.*') ? 'active' : '' }}">
                <span class="ico">▧</span>
                <span class="label">Data Referensi</span>
            </a>
            <a href="{{ route('supplier.index') }}" class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                <span class="ico">♧</span>
                <span class="label">Supplier</span>
            </a>
            <a href="{{ route('barang-datang.index') }}" class="{{ request()->routeIs('barang-datang.*') ? 'active' : '' }}">
                <span class="ico">⇩</span>
                <span class="label">Barang Datang</span>
            </a>
            <a href="{{ route('stok.index') }}" class="{{ request()->routeIs('stok.*') ? 'active' : '' }}">
                <span class="ico">▥</span>
                <span class="label">Stok Gudang</span>
            </a>
            <a href="{{ route('kartu-stok.index') }}" class="{{ request()->routeIs('kartu-stok.*') ? 'active' : '' }}">
                <span class="ico">▣</span>
                <span class="label">Kartu Stok</span>
            </a>
            <a href="{{ route('pengguna.index') }}" class="{{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                <span class="ico">♙</span>
                <span class="label">Pengguna &amp; Hak Akses</span>
            </a>
        @elseif ($isAdminBidang)
            <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                <span class="ico">▤</span>
                <span class="label">Katalog &amp; Stok</span>
            </a>
        @elseif ($isKepala)
            <a href="{{ route('monitoring.index') }}" class="{{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                <span class="ico">◫</span>
                <span class="label">Monitoring Stok</span>
            </a>
        @endif
    </nav>

    <div class="sidefoot">
        Dinas Perumahan dan Kawasan Pemukiman Kota Kediri<br>
        SIP-BARANG &bull; {{ date('Y') }}
    </div>
</aside>
