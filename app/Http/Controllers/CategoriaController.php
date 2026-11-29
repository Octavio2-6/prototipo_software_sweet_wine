<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = $request->string('pesquisa')->toString();
        $categorias = Categoria::query()
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where('nome', 'like', "%{$pesquisa}%")
                    ->orWhere('descricao', 'like', "%{$pesquisa}%");
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function show(Categoria $categoria): View
    {
        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria): View
    {
        return view('categorias.edit', compact('categoria'));
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'descricao' => ['required', 'string', 'max:1000'],
        ], [
            'nome.required' => 'Informe o nome da categoria',
            'nome.max' => 'O nome deve ter no máximo 100 caracteres',
            'descricao.required' => 'Informe a descrição da categoria',
            'descricao.string' => 'A descrição deve ser um texto',
            'descricao.max' => 'A descrição deve ter no máximo 1000 caracteres',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Categoria::create($this->validar($request));

        return redirect()->route('categorias.index')
            ->with('sucesso', 'Categoria cadastrada com sucesso');
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($this->validar($request));

        return redirect()->route('categorias.index')
            ->with('sucesso', 'Categoria atualizada com sucesso');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('sucesso', 'Categoria removida com sucesso');
    }
}
