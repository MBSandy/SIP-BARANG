<x-app-layout title="Monitoring Stok" breadcrumb="Monitoring Stok">
    <div class="heading">
        <div>
            <h1>Monitoring Stok</h1>
            <p>Pemantauan stok kritis dan ketersediaan barang gudang.</p>
        </div>
    </div>

    <div class="cards">
        <x-stat-card label="Total Barang" :value="$totalJenis" subtitle="Master data" icon="▤" />
        <x-stat-card label="Stok Aman" :value="$stokAman" subtitle="Di atas minimum" icon="✓" />
        <x-stat-card label="Stok Kritis" :value="$stokKritis" subtitle="Di bawah / sama minimum" icon="!" />
        <x-stat-card label="Stok Habis" :value="$stokHabis" subtitle="Tidak tersedia" icon="×" />
    </div>

    <x-panel title="Barang Perlu Perhatian">
        <x-slot:tools>
            <input class="search" type="search" placeholder="Filter barang kritis..." data-table-filter>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Stok</th>
                        <th>Minimum</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangKritis as $barang)
                        <tr data-filter-row>
                            <td>{{ $barang->kode }}</td>
                            <td>{{ $barang->nama }}</td>
                            <td>{{ $barang->stok }} {{ $barang->satuan->nama }}</td>
                            <td>{{ $barang->stok_minimum }} {{ $barang->satuan->nama }}</td>
                            <td>{{ $barang->lokasi->nama }}</td>
                            <td><x-status-pill :status="$barang->stockCondition()" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">Tidak ada barang dengan stok kritis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>
</x-app-layout>
