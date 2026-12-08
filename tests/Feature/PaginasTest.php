<?php

it('toont de publieke pagina\'s', function (string $route) {
    $this->get(route($route))->assertOk();
})->with(['home', 'info', 'contact', 'privacy']);

it('valideert het contactformulier', function () {
    $this->post(route('contact.verzend'), [])->assertSessionHasErrors(['naam', 'email', 'onderwerp', 'bericht']);
});
