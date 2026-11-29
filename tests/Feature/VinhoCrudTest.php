<?php

use App\Models\User;

use function Pest\Laravel\actingAs;

test('usuario autenticado pode abrir o cadastro de vinhos', function () {
    $usuario = User::factory()->create();

    actingAs($usuario)
        ->get(route('vinhos.index'))
        ->assertOk()
        ->assertSee('Vinhos');
});
