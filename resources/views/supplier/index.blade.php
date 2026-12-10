<x-app-layout title="Supplier" breadcrumb="Supplier">
    <div class="heading">
        <div>
            <h1>Supplier</h1>
            <p>Data referensi pemasok untuk transaksi barang datang.</p>
        </div>
        <button type="button" class="btn" data-modal-open="modal-create-supplier">+ Tambah Supplier</button>
    </div>

    <x-panel title="Daftar Supplier">
        <x-slot:tools>
            <form method="GET" action="{{ route('supplier.index') }}" class="tabletools">
                <input
                    class="search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama supplier..."
                    data-table-filter
                >
                <button type="submit" class="btn secondary small">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('supplier.index') }}" class="btn secondary small">Reset</a>
                @endif
            </form>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr data-filter-row>
                            <td>{{ $supplier->kode }}</td>
                            <td>{{ $supplier->nama }}</td>
                            <td>{{ $supplier->alamat ?: '—' }}</td>
                            <td>{{ $supplier->telepon ?: '—' }}</td>
                            <td>
                                <div class="tabletools">
                                    <button
                                        type="button"
                                        class="btn secondary small"
                                        data-modal-open="modal-edit-supplier-{{ $supplier->id }}"
                                    >Edit</button>
                                    <form method="POST" action="{{ route('supplier.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier {{ $supplier->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn danger small">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="muted">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($suppliers->hasPages())
            <div class="pagination-wrap">
                {{ $suppliers->links() }}
            </div>
        @endif
    </x-panel>

    @push('modals')
        <x-modal id="modal-create-supplier" title="Tambah Supplier" :open="$errors->createSupplier->any()">
            <form method="POST" action="{{ route('supplier.store') }}">
                @csrf
                <div class="formgrid">
                    <div class="field">
                        <label for="sup-kode">Kode Supplier</label>
                        <input id="sup-kode" name="kode" type="text" value="{{ old('kode', $nextCode) }}" required>
                        @error('kode', 'createSupplier')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="sup-nama">Nama Supplier</label>
                        <input id="sup-nama" name="nama" type="text" value="{{ old('nama') }}" required>
                        @error('nama', 'createSupplier')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="sup-alamat">Alamat</label>
                        <input id="sup-alamat" name="alamat" type="text" value="{{ old('alamat') }}">
                    </div>
                    <div class="field">
                        <label for="sup-telepon">Telepon</label>
                        <input id="sup-telepon" name="telepon" type="text" value="{{ old('telepon') }}">
                    </div>
                </div>
                <div class="actions">
                    <button type="button" class="btn secondary" data-modal-close>Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </x-modal>

        @foreach ($suppliers as $supplier)
            <x-modal :id="'modal-edit-supplier-' . $supplier->id" :title="'Ubah Supplier: ' . $supplier->kode">
                <form method="POST" action="{{ route('supplier.update', $supplier) }}">
                    @csrf
                    @method('PUT')
                    <div class="formgrid">
                        <div class="field">
                            <label for="edit-sup-kode-{{ $supplier->id }}">Kode Supplier</label>
                            <input id="edit-sup-kode-{{ $supplier->id }}" name="kode" type="text" value="{{ $supplier->kode }}" required>
                        </div>
                        <div class="field">
                            <label for="edit-sup-nama-{{ $supplier->id }}">Nama Supplier</label>
                            <input id="edit-sup-nama-{{ $supplier->id }}" name="nama" type="text" value="{{ $supplier->nama }}" required>
                        </div>
                        <div class="field">
                            <label for="edit-sup-alamat-{{ $supplier->id }}">Alamat</label>
                            <input id="edit-sup-alamat-{{ $supplier->id }}" name="alamat" type="text" value="{{ $supplier->alamat }}">
                        </div>
                        <div class="field">
                            <label for="edit-sup-telepon-{{ $supplier->id }}">Telepon</label>
                            <input id="edit-sup-telepon-{{ $supplier->id }}" name="telepon" type="text" value="{{ $supplier->telepon }}">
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
