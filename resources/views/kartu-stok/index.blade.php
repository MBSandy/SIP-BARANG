<x-app-layout title="Kartu Stok" breadcrumb="Kartu Stok">
    <div class="heading">
        <div>
            <h1>Kartu Stok</h1>
            <p>Riwayat mutasi barang masuk dan keluar dengan saldo setelah transaksi.</p>
        </div>
    </div>

    <x-panel title="Riwayat Kartu Stok">
        <x-slot:tools>
            <form method="GET" action="{{ route('kartu-stok.index') }}" class="tabletools">
                <select name="barang_id" class="filter-select" aria-label="Filter barang">
                    <option value="">Semua Barang</option>
                    @foreach ($barangs as $barang)
                        <option value="{{ $barang->id }}" @selected($selectedBarangId === $barang->id)>
                            {{ $barang->kode }} — {{ $barang->nama }}
                        </option>
                    @endforeach
                </select>
                <select name="jenis" class="filter-select" aria-label="Filter jenis mutasi">
                    <option value="">Semua Jenis</option>
                    @foreach ($jenisOptions as $option)
                        <option value="{{ $option->value }}" @selected($selectedJenis === $option->value)>
                            {{ $option->value }}
                        </option>
                    @endforeach
                </select>
                <input
                    class="search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari referensi, barang, atau pengguna..."
                    data-table-filter
                >
                <button type="submit" class="btn secondary small">Filter</button>
                @if ($search !== '' || $selectedBarangId !== null || $selectedJenis !== '')
                    <a href="{{ route('kartu-stok.index') }}" class="btn secondary small">Reset</a>
                @endif
            </form>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Referensi</th>
                        <th>Jumlah</th>
                        <th>Saldo Setelah</th>
                        <th>Pengguna</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mutasi as $item)
                        @php
                            $isMasuk = $item->isMasuk();
                            $nomorBarangDatang = $item->tipe_referensi === \App\Enums\TipeReferensiStok::BarangDatang && $item->id_referensi !== null
                                ? $barangDatangNomorMap->get($item->id_referensi)
                                : null;
                        @endphp
                        <tr data-filter-row>
                            <td class="tabular-num">{{ $item->waktu->format('Y-m-d H:i') }}</td>
                            <td>{{ $item->barang->nama }}</td>
                            <td>
                                <x-status-pill
                                    :status="$item->jenis->value"
                                    :variant="$isMasuk ? 'green' : 'red'"
                                />
                            </td>
                            <td class="tabular-num">
                                @if ($nomorBarangDatang)
                                    <b>{{ $nomorBarangDatang }}</b>
                                    <div class="muted smalltxt">{{ $item->tipeReferensiLabel() }}</div>
                                @elseif ($item->id_referensi !== null)
                                    <b>#{{ $item->id_referensi }}</b>
                                    <div class="muted smalltxt">{{ $item->tipeReferensiLabel() }}</div>
                                @else
                                    <b>{{ $item->tipeReferensiLabel() }}</b>
                                    <div class="muted smalltxt">—</div>
                                @endif
                            </td>
                            <td class="{{ $isMasuk ? 'mutasi-masuk' : 'mutasi-keluar' }}">
                                {{ $item->formattedJumlah() }}
                            </td>
                            <td class="tabular-num"><b>{{ $item->saldo_setelah }}</b></td>
                            <td>{{ $item->pengguna->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Belum ada riwayat mutasi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mutasi->hasPages())
            <div class="pagination-wrap">
                {{ $mutasi->links() }}
            </div>
        @endif
    </x-panel>
</x-app-layout>
