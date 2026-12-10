<x-app-layout title="Master Barang" breadcrumb="Master Barang">
    <div class="heading">
        <div>
            <h1>Master Barang</h1>
            <p>Kelola data barang, kategori, satuan, lokasi gudang, dan stok minimum.</p>
        </div>
        <button type="button" class="btn" data-modal-open="modal-create-barang">+ Tambah Barang</button>
    </div>

    <x-panel title="Daftar Barang">
        <x-slot:tools>
            <form method="GET" action="{{ route('barang.index') }}" class="tabletools">
                <input
                    class="search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama barang..."
                    data-table-filter
                >
                <button type="submit" class="btn secondary small">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('barang.index') }}" class="btn secondary small">Reset</a>
                @endif
            </form>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Minimum</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $barang)
                        <tr data-filter-row>
                            <td>{{ $barang->kode }}</td>
                            <td>{{ $barang->nama }}</td>
                            <td>{{ $barang->kategori->nama }}</td>
                            <td>{{ $barang->satuan->nama }}</td>
                            <td>{{ $barang->lokasi->nama }}</td>
                            <td>{{ $barang->stok }}</td>
                            <td>{{ $barang->stok_minimum }}</td>
                            <td><x-status-pill :status="$barang->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                            <td>
                                <div class="tabletools">
                                    <button
                                        type="button"
                                        class="btn secondary small"
                                        data-modal-open="modal-edit-barang-{{ $barang->id }}"
                                    >Edit</button>
                                    <form method="POST" action="{{ route('barang.destroy', $barang) }}" onsubmit="return confirm('Hapus barang {{ $barang->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn danger small">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="muted">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barangs->hasPages())
            <div class="pagination-wrap">
                {{ $barangs->links() }}
            </div>
        @endif
    </x-panel>

    @push('modals')
        <x-modal id="modal-create-barang" title="Tambah Barang" :open="$errors->createBarang->any()">
            <form method="POST" action="{{ route('barang.store') }}">
                @csrf
                <div class="formgrid">
                    <div class="field">
                        <label for="create-kode">Kode Barang</label>
                        <input id="create-kode" name="kode" type="text" value="{{ old('kode', $nextCode) }}" required>
                        @error('kode', 'createBarang')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="create-nama">Nama Barang</label>
                        <input id="create-nama" name="nama" type="text" value="{{ old('nama') }}" required>
                        @error('nama', 'createBarang')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="create-kategori">Kategori</label>
                        <select id="create-kategori" name="kategori_id" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id', 'createBarang')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="create-satuan">Satuan</label>
                        <select id="create-satuan" name="satuan_id" required>
                            <option value="">Pilih Satuan</option>
                            @foreach ($satuans as $satuan)
                                <option value="{{ $satuan->id }}" @selected(old('satuan_id') == $satuan->id)>{{ $satuan->nama }}</option>
                            @endforeach
                        </select>
                        @error('satuan_id', 'createBarang')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="create-lokasi">Lokasi Gudang</label>
                        <select id="create-lokasi" name="lokasi_id" required>
                            <option value="">Pilih Lokasi</option>
                            @foreach ($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}" @selected(old('lokasi_id') == $lokasi->id)>{{ $lokasi->nama }}</option>
                            @endforeach
                        </select>
                        @error('lokasi_id', 'createBarang')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="create-min">Stok Minimum</label>
                        <input id="create-min" name="stok_minimum" type="number" min="0" value="{{ old('stok_minimum', 10) }}" required>
                        @error('stok_minimum', 'createBarang')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field full" style="display: flex; align-items: center; gap: 8px;">
                        <input id="create-active" name="is_active" type="checkbox" value="1" style="width: auto;" checked>
                        <label for="create-active" style="margin: 0; font-weight: 600;">Status Aktif</label>
                    </div>
                </div>
                <div class="actions">
                    <button type="button" class="btn secondary" data-modal-close>Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </x-modal>

        @foreach ($barangs as $barang)
            <x-modal :id="'modal-edit-barang-' . $barang->id" :title="'Ubah Barang: ' . $barang->kode">
                <form method="POST" action="{{ route('barang.update', $barang) }}">
                    @csrf
                    @method('PUT')
                    <div class="formgrid">
                        <div class="field">
                            <label for="edit-kode-{{ $barang->id }}">Kode Barang</label>
                            <input id="edit-kode-{{ $barang->id }}" name="kode" type="text" value="{{ $barang->kode }}" required>
                        </div>
                        <div class="field">
                            <label for="edit-nama-{{ $barang->id }}">Nama Barang</label>
                            <input id="edit-nama-{{ $barang->id }}" name="nama" type="text" value="{{ $barang->nama }}" required>
                        </div>
                        <div class="field">
                            <label for="edit-kategori-{{ $barang->id }}">Kategori</label>
                            <select id="edit-kategori-{{ $barang->id }}" name="kategori_id" required>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" @selected($barang->kategori_id === $kategori->id)>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="edit-satuan-{{ $barang->id }}">Satuan</label>
                            <select id="edit-satuan-{{ $barang->id }}" name="satuan_id" required>
                                @foreach ($satuans as $satuan)
                                    <option value="{{ $satuan->id }}" @selected($barang->satuan_id === $satuan->id)>{{ $satuan->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="edit-lokasi-{{ $barang->id }}">Lokasi Gudang</label>
                            <select id="edit-lokasi-{{ $barang->id }}" name="lokasi_id" required>
                                @foreach ($lokasis as $lokasi)
                                    <option value="{{ $lokasi->id }}" @selected($barang->lokasi_id === $lokasi->id)>{{ $lokasi->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="edit-min-{{ $barang->id }}">Stok Minimum</label>
                            <input id="edit-min-{{ $barang->id }}" name="stok_minimum" type="number" min="0" value="{{ $barang->stok_minimum }}" required>
                        </div>
                        <div class="field full" style="display: flex; align-items: center; gap: 8px;">
                            <input id="edit-active-{{ $barang->id }}" name="is_active" type="checkbox" value="1" style="width: auto;" @checked($barang->is_active)>
                            <label for="edit-active-{{ $barang->id }}" style="margin: 0; font-weight: 600;">Status Aktif</label>
                        </div>
                    </div>
                    <div class="actions">
                        <button type="button" class="btn secondary" data-modal-close>Batal</button>
                        <button type="submit" class="btn">Simpan Perubahan</button>
                    </div>
                </form>
            </x-modal>
        @endforeach
    @endpush
</x-app-layout>
