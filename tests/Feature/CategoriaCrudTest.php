<?php

use App\Models\Categoria;
use App\Models\User;

use function Pest\Laravel\actingAs;

test('usuario autenticado pode cadastrar uma categoria', function () {
    $usuario = User::factory()->create();

    actingAs($usuario)
        ->post(route('categorias.store'), [
            'nome' => 'Tintos',
            'descricao' => 'Vinhos tintos de diferentes regiões.',
        ])
        ->assertRedirect(route('categorias.index'));

    $this->assertDatabaseHas('categorias', [
        'nome' => 'Tintos',
        'descricao' => 'Vinhos tintos de diferentes regiões.',
    ]);
});

test('nome da categoria é obrigatório', function () {
    $usuario = User::factory()->create();

    actingAs($usuario)
        ->from(route('categorias.create'))
        ->post(route('categorias.store'), [
            'nome' => '',
            'descricao' => 'Descrição válida',
        ])
        ->assertRedirect(route('categorias.create'))
        ->assertSessionHasErrors(['nome' => 'Informe o nome da categoria']);
});

test('usuario autenticado pode pesquisar categorias paginadas', function () {
    $usuario = User::factory()->create();
    Categoria::query()->create([
        'nome' => 'Espumantes',
        'descricao' => 'Vinhos com perlage.',
    ]);

    actingAs($usuario)
        ->get(route('categorias.index', ['pesquisa' => 'Espum']))
        ->assertOk()
        ->assertSee('Espumantes');
});
