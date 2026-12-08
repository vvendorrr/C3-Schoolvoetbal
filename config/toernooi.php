<?php

// Alle toernooi-gegevens op één plek. Pas hier aan zodra de data bekend zijn.
return [
    'naam' => 'Schoolvoetbaltoernooi',
    'locatie' => 'MOK, Bergen op Zoom',
    'contact_email' => env('TOERNOOI_CONTACT_EMAIL', 'info@example.test'),
    'contact_telefoon' => null,

    // "Nog uit te zoeken" volgens het interview: exacte toernooidata.
    'dagen' => [
        ['label' => 'Dag 1', 'datum' => null, 'groepen' => ['Groep 3-4', '1e klas middelbaar'], 'kleur' => 'lucht'],
        ['label' => 'Dag 2', 'datum' => null, 'groepen' => ['Groep 5-6', 'Groep 7-8'], 'kleur' => 'bloesem'],
    ],

    'categorieen' => [
        ['naam' => 'Groep 3-4', 'spelers_in_veld' => 8, 'veld' => 'Kwartveld'],
        ['naam' => 'Groep 5-6', 'spelers_in_veld' => 8, 'veld' => 'Halfveld'],
        ['naam' => 'Groep 7-8', 'spelers_in_veld' => 10, 'veld' => 'Heel veld'],
        ['naam' => '1e klas middelbaar', 'spelers_in_veld' => 11, 'veld' => 'Heel veld'],
    ],

    'spelers_per_team' => ['min' => 8, 'max' => 12],
    'teams_per_poule' => ['min' => 4, 'max' => 5],
    'punten' => ['winst' => 3, 'gelijkspel' => 1, 'verlies' => 0],

    // AVG: gegevens worden na 1 tot 2 jaar verwijderd.
    'bewaartermijn_jaren' => 2,
];
