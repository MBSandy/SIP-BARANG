<x-app-layout title="Stok Gudang" breadcrumb="Stok Gudang">
    <div class="heading">
        <div>
            <h1>Stok Gudang</h1>
            <p>Pantau saldo barang dibandingkan stok minimum.</p>
        </div>
    </div>

    <div class="cards">
        <x-stat-card label="Jenis Barang" :value="$totalJenis" subtitle="Barang terdaftar" icon="▤" />
        <x-stat-card label="Stok Aman" :value="$stokAman" subtitle="Di atas minimum" icon="✓" />
        <x-stat-card label="Stok Menipis" :value="$stokMenipis" subtitle="Perlu perhatian" icon="!" />
        <x-stat-card label="Habis" :value="$stokHabis" subtitle="Tidak tersedia" icon="×" />
    </div>

    <x-panel title="Saldo Persediaan">
        <x-slot:tools>
            <input class="search" type="search" placeholder="Filter barang..." data-table-filter>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr data-filter-row>
                            <td>{{ $barang->kode }}</td>
                            <td>{{ $barang->nama }}</td>
                            <td>{{ $barang->kategori->nama }}</td>
                            <td>{{ $barang->stok }} {{ $barang->satuan->nama }}</td>
                            <td>{{ $barang->stok_minimum }} {{ $barang->satuan->nama }}</td>
                            <td>{{ $barang->lokasi->nama }}</td>
                            <td><x-status-pill :status="$barang->stockCondition()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>
</x-app-layout>
