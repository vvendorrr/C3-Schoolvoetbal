<dl class="grid grid-cols-2 gap-x-4 gap-y-5">
    <div>
        <dt class="text-sm font-bold text-gras-700">Tijd</dt>
        <dd class="mt-1 text-lg font-extrabold">{{ \Illuminate\Support\Carbon::parse($game->time)->format('H:i') }}</dd>
    </div>
    <div>
        <dt class="text-sm font-bold text-gras-700">Veld</dt>
        <dd class="mt-1 text-lg font-extrabold">{{ $game->field }}</dd>
    </div>
    <div class="col-span-2">
        <dt class="text-sm font-bold text-gras-700">Tegenstanders</dt>
        <dd class="mt-1 font-bold">{{ $game->opponents }}</dd>
    </div>
    <div class="col-span-2">
        <dt class="text-sm font-bold text-gras-700">Poule</dt>
        <dd class="mt-1"><span class="chip">{{ $game->pool }}</span></dd>
    </div>
</dl>
