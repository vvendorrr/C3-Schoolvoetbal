<x-layouts.app>
    {{-- Hero --}}
    <section class="container-site pt-8 sm:pt-12">
        <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-gras-100 via-lucht-50 to-room px-6 py-10 sm:px-12 sm:py-14">
            <div class="grid items-center gap-8 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <p class="chip mb-4 bg-white/80">Groep 3 t/m 8 en 1e klas middelbaar</p>
                    <h1 class="text-4xl leading-tight sm:text-5xl">Schoolvoetbaltoernooi bij MOK, Bergen op Zoom</h1>
                    <p class="mt-5 max-w-xl text-lg text-inkt/80">
                        Speel mee in een poule en volg het schema, de uitslagen en de ranglijst.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('info') }}" class="knop knop-primair">Spelregels en info</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="knop knop-rand">Naar mijn dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="knop knop-rand">Inloggen voor schema</a>
                        @endauth
                    </div>
                </div>
                <x-veld-illustratie class="mx-auto hidden w-full max-w-md sm:block lg:max-w-none" />
            </div>
        </div>
    </section>

    {{-- Toernooidagen --}}
    <section class="container-site mt-14" aria-labelledby="dagen-kop">
        <h2 id="dagen-kop" class="sectiekop">Toernooidagen</h2>
        <div class="grid gap-5 md:grid-cols-2">
            @foreach (config('toernooi.dagen') as $dag)
                @php
                    $kleur = $dag['kleur'] === 'bloesem'
                        ? 'bg-bloesem-100 text-bloesem-700'
                        : 'bg-lucht-100 text-lucht-700';
                @endphp
                <article class="kaart">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-xl">{{ $dag['label'] }}</h3>
                        <span class="rounded-full px-3 py-1 text-sm font-extrabold {{ $kleur }}">
                            {{ $dag['datum'] ?? 'Datum volgt' }}
                        </span>
                    </div>
                    <ul class="mt-4 flex flex-wrap gap-2">
                        @foreach ($dag['groepen'] as $groep)
                            <li class="chip">{{ $groep }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Zo doe je mee --}}
    <section class="container-site mt-14" aria-labelledby="stappen-kop">
        <h2 id="stappen-kop" class="sectiekop">Zo doe je mee</h2>
        <ol class="grid gap-5 md:grid-cols-3">
            @php
                $stappen = [
                    ['Inschrijven', 'Schrijf je team in. Een team heeft '.config('toernooi.spelers_per_team.min').' tot '.config('toernooi.spelers_per_team.max').' spelers. Meerdere teams per school kan.'],
                    ['Goedkeuring', 'Na goedkeuring ontvang je een e-mail om een wachtwoord in te stellen.'],
                    ['Spelen', 'Na het inloggen zie je het schema, de uitslagen, de ranglijst en de foto\'s.'],
                ];
            @endphp
            @foreach ($stappen as $i => [$kop, $tekst])
                <li class="kaart">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-zon-100 font-display text-xl font-semibold text-gras-900" aria-hidden="true">{{ $i + 1 }}</span>
                    <h3 class="mt-4 text-xl">{{ $kop }}</h3>
                    <p class="mt-2 text-inkt/80">{{ $tekst }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Info + contact --}}
    <section class="container-site mt-14 grid gap-5 md:grid-cols-2">
        <article class="kaart flex flex-col">
            <h2 class="text-2xl">Spelregels en info</h2>
            <p class="mt-2 flex-1 text-inkt/80">Veldgrootte, puntentelling en praktische zaken.</p>
            <a href="{{ route('info') }}" class="knop knop-rand mt-5">Naar info</a>
        </article>
        <article class="kaart flex flex-col">
            <h2 class="text-2xl">Vragen?</h2>
            <p class="mt-2 flex-1 text-inkt/80">Neem contact op met de organisatie.</p>
            <a href="{{ route('contact') }}" class="knop knop-rand mt-5">Naar contact</a>
        </article>
    </section>
</x-layouts.app>
