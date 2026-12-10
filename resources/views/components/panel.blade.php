@props([
    'title',
    'bodyClass' => '',
])

<div {{ $attributes->merge(['class' => 'panel']) }}>
    <div class="panelhead">
        <h3>{{ $title }}</h3>
        @isset($tools)
            <div class="tabletools">
                {{ $tools }}
            </div>
        @endisset
    </div>

    @if ($bodyClass !== '')
        <div class="{{ $bodyClass }}">
            {{ $slot }}
        </div>
    @else
        {{ $slot }}
    @endif
</div>
