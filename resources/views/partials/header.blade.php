@php
    $links = [
        ['Home', 'home'],
        ['Info', 'info'],
        ['Contact', 'contact'],
    ];
@endphp
<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gras-100 bg-room/90 backdrop-blur">
    <div class="container-site flex h-20 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="rounded-xl" aria-label="Schoolvoetbal, naar de startpagina">
            <x-logo />
        </a>

        {{-- Desktop --}}
        <nav class="hidden items-center gap-1 md:flex" aria-label="Hoofdmenu">
            @foreach ($links as [$naam, $route])
                <a href="{{ route($route) }}"
                   @if (request()->routeIs($route)) aria-current="page" @endif
                   class="rounded-xl px-3.5 py-2 font-bold transition {{ request()->routeIs($route) ? 'bg-gras-100 text-gras-900' : 'text-inkt/80 hover:bg-gras-50 hover:text-gras-900' }}">
                    {{ $naam }}
                </a>
            @endforeach

            @auth
                <a href="{{ route('dashboard') }}" class="knop knop-rand knop-klein ml-3">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="knop knop-primair knop-klein ml-1">Uitloggen</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="knop knop-primair knop-klein ml-3">Inloggen</a>
            @endauth
        </nav>

        {{-- Mobiel --}}
        <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="mobiel-menu"
                class="knop knop-rand knop-klein md:hidden">
            <span x-text="open ? 'Sluiten' : 'Menu'">Menu</span>
        </button>
    </div>

    <nav id="mobiel-menu" x-show="open" x-cloak x-transition.opacity class="border-t border-gras-100 bg-room md:hidden" aria-label="Mobiel menu">
        <div class="container-site flex flex-col gap-1 py-4">
            @foreach ($links as [$naam, $route])
                <a href="{{ route($route) }}"
                   @if (request()->routeIs($route)) aria-current="page" @endif
                   class="rounded-xl px-4 py-3 text-lg font-bold {{ request()->routeIs($route) ? 'bg-gras-100 text-gras-900' : 'text-inkt/80' }}">
                    {{ $naam }}
                </a>
            @endforeach

            @auth
                <a href="{{ route('dashboard') }}" class="knop knop-rand mt-2">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="knop knop-primair w-full">Uitloggen</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="knop knop-primair mt-2">Inloggen</a>
            @endauth
        </div>
    </nav>
</header>
