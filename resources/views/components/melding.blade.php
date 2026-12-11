@props(['type' => 'info'])
@php
    $stijl = match ($type) {
        'succes' => 'border-gras-400 bg-gras-50 text-gras-900',
        'waarschuwing' => 'border-zon-400 bg-zon-50 text-inkt',
        'fout' => 'border-bloesem-600 bg-bloesem-50 text-bloesem-700',
        default => 'border-lucht-400 bg-lucht-50 text-inkt',
    };
    $icoon = match ($type) {
        'succes' => '✓',
        'waarschuwing' => '!',
        'fout' => '×',
        default => 'i',
    };
@endphp
<div role="{{ $type === 'fout' ? 'alert' : 'status' }}" {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-2xl border-2 px-4 py-3 font-semibold $stijl"]) }}>
    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white text-sm font-extrabold" aria-hidden="true">{{ $icoon }}</span>
    <div>{{ $slot }}</div>
</div>
