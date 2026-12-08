<x-layouts.app titel="Spelregels en info">
    <div class="container-site pt-10">
        <h1 class="text-4xl">Spelregels en info</h1>
        <p class="mt-3 max-w-2xl text-lg text-inkt/80">Alles wat je moet weten over het toernooi bij {{ config('toernooi.locatie') }}.</p>

        <section class="mt-10" aria-labelledby="velden-kop">
            <h2 id="velden-kop" class="sectiekop">Veldgrootte per groep</h2>
            <div class="overflow-x-auto rounded-2xl border border-gras-100 bg-white shadow-zacht">
                <table class="w-full min-w-[28rem] text-left">
                    <thead class="bg-gras-50 text-sm uppercase tracking-wide text-gras-800">
                        <tr>
                            <th scope="col" class="px-5 py-3">Groep</th>
                            <th scope="col" class="px-5 py-3">Spelers in het veld</th>
                            <th scope="col" class="px-5 py-3">Veldgrootte</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gras-100">
                        @foreach (config('toernooi.categorieen') as $categorie)
                            <tr>
                                <th scope="row" class="px-5 py-3.5 font-bold">{{ $categorie['naam'] }}</th>
                                <td class="px-5 py-3.5">{{ $categorie['spelers_in_veld'] }}</td>
                                <td class="px-5 py-3.5">{{ $categorie['veld'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-12 grid gap-5 md:grid-cols-3">
            <article class="kaart">
                <h2 class="text-xl">Punten</h2>
                <ul class="mt-3 space-y-2 font-semibold">
                    <li class="flex justify-between"><span>Winst</span><span class="chip">{{ config('toernooi.punten.winst') }} punten</span></li>
                    <li class="flex justify-between"><span>Gelijkspel</span><span class="chip">{{ config('toernooi.punten.gelijkspel') }} punt</span></li>
                    <li class="flex justify-between"><span>Verlies</span><span class="chip">{{ config('toernooi.punten.verlies') }} punten</span></li>
                </ul>
                <p class="mt-4 text-sm text-inkt/75">Een team dat niet komt opdagen verliest.</p>
            </article>
            <article class="kaart">
                <h2 class="text-xl">Poules en schema</h2>
                <p class="mt-3 text-inkt/80">
                    Er wordt gespeeld in poules van {{ config('toernooi.teams_per_poule.min') }} tot {{ config('toernooi.teams_per_poule.max') }} teams.
                    Bij elke wedstrijd staan de aanvangstijd en het veldnummer. Pauzes zijn niet in het schema opgenomen.
                </p>
            </article>
            <article class="kaart">
                <h2 class="text-xl">Teams en scheidsrechters</h2>
                <p class="mt-3 text-inkt/80">
                    Een team bestaat uit {{ config('toernooi.spelers_per_team.min') }} tot {{ config('toernooi.spelers_per_team.max') }} spelers.
                    Een scheidsrechter wordt bij voorkeur door de school aangeleverd en fluit niet bij de eigen school.
                </p>
            </article>
        </div>

    </div>
</x-layouts.app>
