<x-app-layout title="Katalog & Stok" breadcrumb="Katalog & Stok">
    <div class="heading">
        <div>
            <h1>Katalog &amp; Stok Barang</h1>
            <p>Lihat barang dan ketersediaan stok untuk kebutuhan bidang.</p>
        </div>
    </div>

    <x-panel title="Katalog Barang">
        <x-slot:tools>
            <input class="search" type="search" placeholder="Filter katalog..." data-table-filter>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Stok Tersedia</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr data-filter-row>
                            <td>{{ $barang->kode }}</td>
                            <td>{{ $barang->nama }}</td>
                            <td>{{ $barang->kategori->nama }}</td>
                            <td>{{ $barang->satuan->nama }}</td>
                            <td>{{ $barang->stok }}</td>
                            <td><x-status-pill :status="$barang->stok > 0 ? 'Tersedia' : 'Habis'" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">Belum ada barang aktif di katalog.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-panel>
</x-app-layout>
