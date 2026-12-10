<x-app-layout :title="$isHead ? 'Dashboard Monitoring' : 'Dashboard'" :breadcrumb="$isHead ? 'Dashboard Monitoring' : 'Dashboard'">
    <div class="heading">
        <div>
            <h1>{{ $isHead ? 'Dashboard Monitoring' : 'Selamat datang di SIP-BARANG' }}</h1>
            <p>Ringkasan data master barang, ketersediaan stok gudang, dan referensi sistem.</p>
        </div>

        @if ($isBagianAset)
            <a href="{{ route('barang.index') }}" class="btn">Kelola Master Barang</a>
        @elseif ($isAdminBidang)
            <a href="{{ route('katalog.index') }}" class="btn">Lihat Katalog Barang</a>
        @elseif ($isHead)
            <a href="{{ route('monitoring.index') }}" class="btn">Monitoring Stok</a>
        @endif
    </div>

    <div class="cards">
        <x-stat-card label="Jenis Barang" :value="$totalBarang" subtitle="Master barang terdaftar" icon="▤" />
        <x-stat-card label="Stok Aman" :value="$stokAmanCount" subtitle="Di atas batas minimum" icon="✓" />
        <x-stat-card label="Stok Kritis" :value="$stokKritisCount" subtitle="Mencapai batas minimum" icon="!" />
        @if ($isBagianAset)
            <x-stat-card label="Supplier" :value="$totalSupplier" subtitle="Pemasok terdaftar" icon="♧" />
        @else
            <x-stat-card label="Pengguna Aktif" :value="$totalPenggunaAktif" subtitle="Akun aktif sistem" icon="♙" />
        @endif
    </div>

    <div class="grid2">
        <x-panel title="Barang Perlu Perhatian">
            <div class="tablewrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Lokasi</th>
                            <th>Stok / Min</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangKritis as $item)
                            <tr>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->lokasi->nama }}</td>
                                <td>{{ $item->stok }} / {{ $item->stok_minimum }} {{ $item->satuan->nama }}</td>
                                <td><x-status-pill :status="$item->stockCondition()" /></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="muted">Semua barang berada di atas stok minimum.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-panel>

        <x-panel title="Status Persediaan" body-class="panelbody">
            @forelse ($barangs->take(8) as $item)
                @php
                    $denominator = max(1, $item->stok_minimum * 2);
                    $percent = min(100, (int) round(($item->stok / $denominator) * 100));
                    $barColor = $item->stok <= $item->stok_minimum ? '#d58a24' : '#4e83e8';
                @endphp
                <div class="barrow">
                    <span title="{{ $item->nama }}">{{ \Illuminate\Support\Str::limit($item->nama, 18) }}</span>
                    <div class="bar">
                        <i style="width: {{ $percent }}%; background: {{ $barColor }};"></i>
                    </div>
                    <b>{{ $item->stok }} {{ $item->satuan->nama }}</b>
                </div>
            @empty
                <p class="muted smalltxt" style="margin: 0;">Belum ada data barang.</p>
            @endforelse
        </x-panel>
    </div>

    <div class="notice">
        Data pada halaman ini diambil langsung dari basis data aplikasi. Modul transaksi (barang datang, permintaan, distribusi, dan kartu stok) akan diintegrasikan pada tahap berikutnya.
    </div>
</x-app-layout>
