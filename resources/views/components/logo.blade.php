@props(['klein' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg viewBox="0 0 48 48" class="{{ $klein ? 'h-9 w-9' : 'h-11 w-11' }} shrink-0" aria-hidden="true">
        <circle cx="24" cy="24" r="21" fill="#fff" stroke="#35704A" stroke-width="3"/>
        <path d="M24 15.5l7.2 5.2-2.75 8.5h-8.9l-2.75-8.5z" fill="#35704A"/>
        <path d="M24 15.5V7M31.2 20.7l8-2.6M28.45 29.2l5 6.9M19.55 29.2l-5 6.9M16.8 20.7l-8-2.6" stroke="#35704A" stroke-width="2.5" stroke-linecap="round" fill="none"/>
    </svg>
    <span class="leading-tight">
        <span class="block font-display text-lg font-semibold text-gras-900">Schoolvoetbal</span>
        <span class="block text-xs font-bold uppercase tracking-wider text-gras-700">MOK · Bergen op Zoom</span>
    </span>
</span>
