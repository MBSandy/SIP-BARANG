<x-app-layout title="Pengguna & Hak Akses" breadcrumb="Pengguna & Hak Akses">
    <div class="heading">
        <div>
            <h1>Pengguna &amp; Hak Akses</h1>
            <p>Kelola akun pengguna, NIP, peran (RBAC), dan bidang.</p>
        </div>
        <button type="button" class="btn" data-modal-open="modal-create-user">+ Tambah Pengguna</button>
    </div>

    <x-panel title="Daftar Pengguna">
        <x-slot:tools>
            <input class="search" type="search" placeholder="Filter pengguna..." data-table-filter>
        </x-slot:tools>

        <div class="tablewrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Bidang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr data-filter-row>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->nip ?: '—' }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->roleLabel() }}</td>
                            <td>{{ $item->bidang?->nama ?? '—' }}</td>
                            <td><x-status-pill :status="$item->is_active ? 'Aktif' : 'Nonaktif'" /></td>
                            <td>
                                <div class="tabletools">
                                    <button
                                        type="button"
                                        class="btn secondary small"
                                        data-modal-open="modal-edit-user-{{ $item->id }}"
                                    >Edit</button>
                                    @if (! auth()->user()->is($item))
                                        <form method="POST" action="{{ route('pengguna.destroy', $item) }}" onsubmit="return confirm('Hapus pengguna {{ $item->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn danger small">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="muted">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="pagination-wrap">
                {{ $users->links() }}
            </div>
        @endif
    </x-panel>

    @push('modals')
        <x-modal id="modal-create-user" title="Tambah Pengguna" :open="$errors->createUser->any()">
            <form method="POST" action="{{ route('pengguna.store') }}">
                @csrf
                <div class="formgrid">
                    <div class="field">
                        <label for="user-name">Nama Lengkap</label>
                        <input id="user-name" name="name" type="text" value="{{ old('name') }}" required>
                        @error('name', 'createUser')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="user-nip">NIP</label>
                        <input id="user-nip" name="nip" type="text" value="{{ old('nip') }}">
                    </div>
                    <div class="field">
                        <label for="user-email">Email</label>
                        <input id="user-email" name="email" type="email" value="{{ old('email') }}" required>
                        @error('email', 'createUser')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="user-password">Kata Sandi</label>
                        <input id="user-password" name="password" type="password" minlength="6" required>
                        @error('password', 'createUser')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="user-role">Peran</label>
                        <select id="user-role" name="role" required>
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="user-bidang">Bidang (Opsional)</label>
                        <select id="user-bidang" name="bidang_id">
                            <option value="">Tidak ada / Lintas Bidang</option>
                            @foreach ($bidangs as $bidang)
                                <option value="{{ $bidang->id }}" @selected(old('bidang_id') == $bidang->id)>{{ $bidang->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field full" style="display: flex; align-items: center; gap: 8px;">
                        <input id="user-active" name="is_active" type="checkbox" value="1" style="width: auto;" checked>
                        <label for="user-active" style="margin: 0; font-weight: 600;">Akun Aktif</label>
                    </div>
                </div>
                <div class="actions">
                    <button type="button" class="btn secondary" data-modal-close>Batal</button>
                    <button type="submit" class="btn">Simpan</button>
                </div>
            </form>
        </x-modal>

        @foreach ($users as $item)
            <x-modal :id="'modal-edit-user-' . $item->id" :title="'Ubah Pengguna: ' . $item->name">
                <form method="POST" action="{{ route('pengguna.update', $item) }}">
                    @csrf
                    @method('PUT')
                    <div class="formgrid">
                        <div class="field">
                            <label for="edit-user-name-{{ $item->id }}">Nama Lengkap</label>
                            <input id="edit-user-name-{{ $item->id }}" name="name" type="text" value="{{ $item->name }}" required>
                        </div>
                        <div class="field">
                            <label for="edit-user-nip-{{ $item->id }}">NIP</label>
                            <input id="edit-user-nip-{{ $item->id }}" name="nip" type="text" value="{{ $item->nip }}">
                        </div>
                        <div class="field">
                            <label for="edit-user-email-{{ $item->id }}">Email</label>
                            <input id="edit-user-email-{{ $item->id }}" name="email" type="email" value="{{ $item->email }}" required>
                        </div>
                        <div class="field">
                            <label for="edit-user-password-{{ $item->id }}">Kata Sandi Baru (Kosongkan jika tetap)</label>
                            <input id="edit-user-password-{{ $item->id }}" name="password" type="password" minlength="6">
                        </div>
                        <div class="field">
                            <label for="edit-user-role-{{ $item->id }}">Peran</label>
                            <select id="edit-user-role-{{ $item->id }}" name="role" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->value }}" @selected($item->roleValue() === $role->value)>{{ $role->value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="edit-user-bidang-{{ $item->id }}">Bidang</label>
                            <select id="edit-user-bidang-{{ $item->id }}" name="bidang_id">
                                <option value="">Tidak ada / Lintas Bidang</option>
                                @foreach ($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}" @selected($item->bidang_id === $bidang->id)>{{ $bidang->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field full" style="display: flex; align-items: center; gap: 8px;">
                            <input id="edit-user-active-{{ $item->id }}" name="is_active" type="checkbox" value="1" style="width: auto;" @checked($item->is_active)>
                            <label for="edit-user-active-{{ $item->id }}" style="margin: 0; font-weight: 600;">Akun Aktif</label>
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
