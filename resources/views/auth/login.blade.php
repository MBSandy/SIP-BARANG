<x-guest-layout title="Masuk">
    <div class="loginbox">
        <div class="loginbrand">
            <div class="logo">SB</div>
            <h2>SIP-BARANG</h2>
            <p>
                Sistem Informasi Pencatatan dan Distribusi Barang Habis Pakai<br>
                Dinas Perumahan dan Kawasan Pemukiman Kota Kediri
            </p>
        </div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="nama@sipbarang.local"
                    required
                    autofocus
                    autocomplete="username"
                >
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                >
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field" style="display: flex; align-items: center; gap: 8px;">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    style="width: auto; margin: 0;"
                    {{ old('remember') ? 'checked' : '' }}
                >
                <label for="remember" style="margin: 0; font-weight: 500; cursor: pointer;">Ingat sesi masuk</label>
            </div>

            <button type="submit" class="btn">Masuk</button>
        </form>
    </div>
</x-guest-layout>
