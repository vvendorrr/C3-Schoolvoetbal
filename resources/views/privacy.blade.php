<x-layouts.app titel="Privacy">
    <div class="container-site pt-10">
        <h1 class="text-4xl">Privacy</h1>
        <div class="tekst mt-6 max-w-2xl">
            <p>Voor het toernooi verwerken we de gegevens die je bij het inschrijven invult: schoolnaam, contactgegevens, groep, aantal spelers en eventueel de scheidsrechter.</p>

            <h2>Wat is openbaar?</h2>
            <p>Alleen ingelogde, goedgekeurde gebruikers zien roosters, uitslagen en foto's. Naam van de school, aantal spelers, groep en contactgegevens zijn niet publiek zichtbaar.</p>

            <h2>Hoe lang bewaren we gegevens?</h2>
            <p>Gegevens worden na {{ config('toernooi.bewaartermijn_jaren') - 1 }} tot {{ config('toernooi.bewaartermijn_jaren') }} jaar verwijderd.</p>

            <h2>Vragen?</h2>
            <p>Neem contact op via de <a class="font-bold underline" href="{{ route('contact') }}">contactpagina</a>.</p>
        </div>
    </div>
</x-layouts.app>
