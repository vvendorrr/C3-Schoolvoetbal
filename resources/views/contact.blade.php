<x-layouts.app titel="Contact">
    <div class="container-site pt-10">
        <h1 class="text-4xl">Contact</h1>
        <p class="mt-3 max-w-2xl text-lg text-inkt/80">Een vraag, of een afgelasting doorgeven? Stuur ons een bericht.</p>

        <div class="mt-10 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
            <form method="POST" action="{{ route('contact.verzend') }}" class="kaart space-y-5">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-veld naam="naam" label="Je naam" autocomplete="name" required />
                    <x-veld naam="email" label="E-mailadres" type="email" autocomplete="email" required />
                </div>
                <x-veld naam="onderwerp" label="Onderwerp" required />
                <div>
                    <label for="bericht" class="label">Bericht</label>
                    <textarea id="bericht" name="bericht" rows="6" required class="invoer @error('bericht') invoer-fout @enderror">{{ old('bericht') }}</textarea>
                    @error('bericht') <p class="foutmelding">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="knop knop-primair">Bericht versturen</button>
            </form>

            <aside class="kaart h-fit bg-lucht-50">
                <h2 class="text-xl">Organisatie</h2>
                <dl class="mt-4 space-y-3">
                    <div>
                        <dt class="text-sm font-bold text-lucht-700">Locatie</dt>
                        <dd>{{ config('toernooi.locatie') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-bold text-lucht-700">E-mail</dt>
                        <dd><a class="underline" href="mailto:{{ config('toernooi.contact_email') }}">{{ config('toernooi.contact_email') }}</a></dd>
                    </div>
                    @if (config('toernooi.contact_telefoon'))
                        <div>
                            <dt class="text-sm font-bold text-lucht-700">Telefoon</dt>
                            <dd>{{ config('toernooi.contact_telefoon') }}</dd>
                        </div>
                    @endif
                </dl>
            </aside>
        </div>
    </div>
</x-layouts.app>
