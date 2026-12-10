@props([
    'label',
    'value',
    'subtitle' => '',
    'icon' => '▤',
])

<div class="stat">
    <div class="top">
        <span>{{ $label }}</span>
        <b class="symbol">{{ $icon }}</b>
    </div>
    <strong>{{ $value }}</strong>
    @if ($subtitle !== '')
        <small>{{ $subtitle }}</small>
    @endif
</div>
