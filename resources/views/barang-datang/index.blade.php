<x-app-layout title="Barang Datang" breadcrumb="Barang Datang">
    <div class="heading">
        <div>
            <h1>Barang Datang</h1>
            <p>Catat penerimaan barang beserta supplier, tanggal, petugas, dan detail item.</p>
        </div>
        <button type="button" class="btn" data-modal-open="modal-create-barang-datang">+ Catat Barang Datang</button>
    </div>

    <x-panel title="Riwayat Penerimaan">
        <x-slot:tools>
            <form method="GET" action="{{ route('barang-datang.index') }}" class="tabletools">
                <input
                    class="search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari nomor, dokumen, supplier, atau barang..."
                    data-table-filter
                >
                <button type="submit" class="btn secondary small">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('barang-datang.index') }}" class="btn secondary small">Reset</a>
                @endif
            </form>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Dokumen</th>
                        <th>Petugas</th>
                        <th>Detail Item</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penerimaan as $transaksi)
                        <tr data-filter-row>
                            <td class="tabular-num"><b>{{ $transaksi->nomor_transaksi }}</b></td>
                            <td class="tabular-num">{{ $transaksi->tanggal_masuk->format('Y-m-d') }}</td>
                            <td>{{ $transaksi->supplier->nama }}</td>
                            <td>{{ $transaksi->nomor_dokumen }}</td>
                            <td>{{ $transaksi->petugas->name }}</td>
                            <td>
                                @foreach ($transaksi->details as $detail)
                                    <div>{{ $detail->barang->nama }} × {{ $detail->jumlah_diterima }}</div>
                                @endforeach
                                @if ($transaksi->catatan)
                                    <div class="muted smalltxt">{{ $transaksi->catatan }}</div>
                                @endif
                            </td>
                            <td><x-status-pill :status="$transaksi->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Belum ada data penerimaan barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penerimaan->hasPages())
            <div class="pagination-wrap">
                {{ $penerimaan->links() }}
            </div>
        @endif
    </x-panel>

    @push('modals')
        <x-modal
            id="modal-create-barang-datang"
            title="Catat Barang Datang"
            :open="$errors->createBarangDatang->any()"
        >
            <form method="POST" action="{{ route('barang-datang.store') }}" data-disable-on-submit>
                @csrf
                <div class="formgrid">
                    <div class="field">
                        <label for="bd-nomor-transaksi">Nomor Transaksi</label>
                        <input
                            id="bd-nomor-transaksi"
                            name="nomor_transaksi"
                            type="text"
                            value="{{ old('nomor_transaksi', $nextNomorTransaksi) }}"
                            placeholder="BD-2026-007"
                            readonly
                            required
                        >
                        @error('nomor_transaksi', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="bd-tanggal-masuk">Tanggal Masuk</label>
                        <input
                            id="bd-tanggal-masuk"
                            name="tanggal_masuk"
                            type="date"
                            value="{{ old('tanggal_masuk', $defaultTanggalMasuk) }}"
                            required
                        >
                        @error('tanggal_masuk', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="bd-supplier">Supplier</label>
                        <select id="bd-supplier" name="supplier_id" required>
                            <option value="">Pilih Supplier</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                    {{ $supplier->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="bd-nomor-dokumen">Nomor Dokumen</label>
                        <input
                            id="bd-nomor-dokumen"
                            name="nomor_dokumen"
                            type="text"
                            value="{{ old('nomor_dokumen') }}"
                            placeholder="Nomor Dokumen / Invoice"
                            required
                        >
                        @error('nomor_dokumen', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="bd-petugas">Petugas</label>
                        <input
                            id="bd-petugas"
                            type="text"
                            value="{{ $currentPetugas?->name ?? 'Petugas Bagian Aset' }}"
                            readonly
                        >
                    </div>

                    <div class="field">
                        <label for="bd-barang">Barang</label>
                        <select id="bd-barang" name="barang_id" required>
                            <option value="">Pilih Barang</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}" @selected(old('barang_id') == $barang->id)>
                                    {{ $barang->kode }} — {{ $barang->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field full">
                        <label for="bd-jumlah">Jumlah Diterima</label>
                        <input
                            id="bd-jumlah"
                            name="jumlah_diterima"
                            type="number"
                            min="1"
                            step="1"
                            value="{{ old('jumlah_diterima') }}"
                            placeholder="Masukkan jumlah diterima"
                            required
                        >
                        @error('jumlah_diterima', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field full">
                        <label for="bd-catatan">Catatan</label>
                        <textarea
                            id="bd-catatan"
                            name="catatan"
                            placeholder="Catatan penerimaan (opsional)"
                        >{{ old('catatan') }}</textarea>
                        @error('catatan', 'createBarangDatang')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="actions">
                    <button type="button" class="btn secondary" data-modal-close>Batal</button>
                    <button type="submit" class="btn" data-submitting-text="Menyimpan...">Simpan</button>
                </div>
            </form>
        </x-modal>
    @endpush
</x-app-layout>
