@props(['naam', 'label', 'type' => 'text', 'hulp' => null])
<div>
    <label for="{{ $naam }}" class="label">{{ $label }}</label>
    <input
        id="{{ $naam }}"
        name="{{ $naam }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : old($naam, $attributes->get('value')) }}"
        @if ($errors->has($naam)) aria-invalid="true" aria-describedby="{{ $naam }}-fout" @endif
        {{ $attributes->except('value')->merge(['class' => 'invoer'.($errors->has($naam) ? ' invoer-fout' : '')]) }}
    >
    @if ($hulp)
        <p class="hulptekst">{{ $hulp }}</p>
    @endif
    @error($naam)
        <p class="foutmelding" id="{{ $naam }}-fout">{{ $message }}</p>
    @enderror
</div>
