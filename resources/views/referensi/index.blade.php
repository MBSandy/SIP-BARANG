<x-app-layout title="Data Referensi" breadcrumb="Data Referensi">
    <div class="heading">
        <div>
            <h1>Data Referensi</h1>
            <p>Kelola kategori, satuan, lokasi gudang, dan bidang.</p>
        </div>
    </div>

    @foreach ($sections as $type => $section)
        <x-panel :title="$section['label']">
            <x-slot:tools>
                <button type="button" class="btn soft small" data-modal-open="modal-ref-{{ $type }}">
                    + Tambah {{ $section['label'] }}
                </button>
            </x-slot:tools>

            <div class="tabs">
                @forelse ($section['items'] as $item)
                    <span class="tab">
                        <span>{{ $item->nama }}</span>
                        <form
                            method="POST"
                            action="{{ route('referensi.destroy', [$type, $item->id]) }}"
                            style="display: inline;"
                            onsubmit="return confirm('Hapus {{ $section['label'] }} {{ $item->nama }}?')"
                        >
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                title="Hapus {{ $item->nama }}"
                                style="border: 0; background: transparent; color: var(--red); padding: 0 2px; font-weight: 700;"
                            >&times;</button>
                        </form>
                    </span>
                @empty
                    <span class="muted smalltxt">Belum ada data {{ strtolower($section['label']) }}.</span>
                @endforelse
            </div>
        </x-panel>
    @endforeach

    @push('modals')
        @foreach ($sections as $type => $section)
            <x-modal :id="'modal-ref-' . $type" :title="'Tambah ' . $section['label']">
                <form method="POST" action="{{ route('referensi.store', $type) }}">
                    @csrf
                    <div class="formgrid">
                        <div class="field full">
                            <label for="ref-{{ $type }}">Nama {{ $section['label'] }}</label>
                            <input id="ref-{{ $type }}" name="nama" type="text" placeholder="Masukkan nama {{ strtolower($section['label']) }}" required>
                        </div>
                    </div>
                    <div class="actions">
                        <button type="button" class="btn secondary" data-modal-close>Batal</button>
                        <button type="submit" class="btn">Simpan</button>
                    </div>
                </form>
            </x-modal>
        @endforeach
    @endpush
</x-app-layout>
