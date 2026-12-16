<?php

use App\Models\User;
use App\Models\Game;

it('toont de publieke pagina\'s', function (string $route) {
    $this->get(route($route))->assertOk();
})->with(['home', 'info', 'contact', 'privacy']);

it('valideert het contactformulier', function () {
    $this->post(route('contact.verzend'), [])->assertSessionHasErrors(['naam', 'email', 'onderwerp', 'bericht']);
});

it('toont het wedstrijdrooster op het dashboard', function () {
    $school = User::factory()->create([
        'name' => 'School A',
        'email_verified_at' => now(),
    ]);

    Game::create([
        'time' => '09:30',
        'field' => 'Veld 2',
        'opponents' => 'School A 1 - School B 1',
        'pool' => 'Poule A',
    ]);

    $this->actingAs($school)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Wedstrijdrooster')
        ->assertSee('Tijd')
        ->assertSee('Veld 2')
        ->assertSee('School A 1 - School B 1')
        ->assertSee('Poule A');
});
