<x-layouts.app titel="Dashboard">
    <div class="container-site pt-10 pb-14">
        <h1 class="text-4xl">Dashboard</h1>

        <section class="mt-8" aria-labelledby="own-games-heading">
            <h2 id="own-games-heading" class="sectiekop">Mijn wedstrijden</h2>

            @if ($schoolGames->isEmpty())
                <article class="kaart">
                    <p class="text-inkt/80">Er zijn nog geen wedstrijden gevonden voor {{ auth()->user()->name }}.</p>
                </article>
            @else
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($schoolGames as $game)
                        <article class="kaart border-gras-200">
                            @include('dashboard.game-card', ['game' => $game])
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mt-12" aria-labelledby="schedule-heading">
            <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <h2 id="schedule-heading" class="sectiekop mb-0">Wedstrijdrooster</h2>
                <label class="w-full sm:w-72">
                    <span class="sr-only">Zoek een team</span>
                    <input
                        id="team-search"
                        type="search"
                        class="invoer"
                        placeholder="Zoek op team..."
                        autocomplete="off"
                    >
                </label>
            </div>

            @if ($games->isEmpty())
                <article class="kaart">
                    <p class="text-inkt/80">Het wedstrijdrooster is nog niet beschikbaar.</p>
                </article>
            @else
                <div id="game-schedule" class="grid gap-5 md:grid-cols-2">
                    @foreach ($games as $game)
                        <article
                            class="kaart game-card"
                            data-team="{{ mb_strtolower($game->opponents) }}"
                        >
                            @include('dashboard.game-card', ['game' => $game])
                        </article>
                    @endforeach
                </div>
                <p id="no-games" class="kaart mt-5 hidden">Geen wedstrijden gevonden voor deze zoekopdracht.</p>
            @endif
        </section>
    </div>

    <script>
        const teamSearch = document.querySelector('#team-search');
        const games = [...document.querySelectorAll('.game-card')];
        const noGames = document.querySelector('#no-games');

        if (teamSearch) {
            teamSearch.addEventListener('input', () => {
                const searchTerm = teamSearch.value.trim().toLocaleLowerCase();
                let visible = 0;

                games.forEach((game) => {
                    const show = game.dataset.team.includes(searchTerm);
                    game.classList.toggle('hidden', !show);
                    visible += show ? 1 : 0;
                });

                noGames?.classList.toggle('hidden', visible !== 0);
            });
        }
    </script>
</x-layouts.app>
