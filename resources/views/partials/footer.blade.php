<footer class="mt-20 border-t border-gras-100 bg-gras-50">
    <div class="container-site flex flex-col gap-6 py-10 md:flex-row md:items-start md:justify-between">
        <div class="max-w-sm">
            <x-logo klein />
            <p class="mt-4 text-sm text-inkt/75">
                Schoolvoetbaltoernooi voor groep 3 t/m 8 en de eerste klas van het middelbaar, bij {{ config('toernooi.locatie') }}.
            </p>
        </div>

        <nav aria-label="Voetmenu" class="grid grid-cols-2 gap-x-12 gap-y-2 text-sm font-bold">
            <a class="hover:underline" href="{{ route('home') }}">Home</a>
            <a class="hover:underline" href="{{ route('info') }}">Spelregels en info</a>
            <a class="hover:underline" href="{{ route('contact') }}">Contact</a>
            <a class="hover:underline" href="{{ route('privacy') }}">Privacy</a>
            @guest
                <a class="hover:underline" href="{{ route('login') }}">Inloggen</a>
            @endguest
        </nav>
    </div>
    <div class="border-t border-gras-100 py-4">
        <p class="container-site text-xs text-inkt/65">
            © {{ date('Y') }} {{ config('toernooi.naam') }} · {{ config('toernooi.locatie') }} ·
            <a class="underline" href="{{ route('contact') }}">Contact</a> ·
            <a class="underline" href="{{ route('privacy') }}">Privacy</a>
        </p>
    </div>
</footer>
