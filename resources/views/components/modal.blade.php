@props([
    'id',
    'title',
    'open' => false,
])

<div
    id="{{ $id }}"
    class="modalback {{ $open ? 'open' : '' }}"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    aria-hidden="{{ $open ? 'false' : 'true' }}"
    data-open-on-load="{{ $open ? 'true' : 'false' }}"
>
    <div class="modal">
        <div class="modalhead">
            <h2 id="{{ $id }}-title">{{ $title }}</h2>
            <button type="button" class="btn secondary small" data-modal-close>Tutup ✕</button>
        </div>
        {{ $slot }}
    </div>
</div>
