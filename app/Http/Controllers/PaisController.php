<?php

namespace App\Http\Controllers;

use App\Models\Pais;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaisController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = $request->string('pesquisa')->toString();
        $paises = Pais::query()
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where('nomePais', 'like', "%{$pesquisa}%")
                    ->orWhere('siglaPais', 'like', "%{$pesquisa}%");
            })
            ->orderBy('nomePais')
            ->paginate(10)
            ->withQueryString();

        return view('paises.index', compact('paises'));
    }

    public function create(): View
    {
        return view('paises.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Pais::create($this->validar($request));

        return redirect()->route('paises.index')
            ->with('sucesso', 'País cadastrado com sucesso');
    }

    public function show(Pais $pais): View
    {
        return view('paises.show', compact('pais'));
    }

    public function edit(Pais $pais): View
    {
        return view('paises.edit', compact('pais'));
    }

    public function update(Request $request, Pais $pais): RedirectResponse
    {
        $pais->update($this->validar($request, $pais));

        return redirect()->route('paises.index')
            ->with('sucesso', 'País atualizado com sucesso');
    }

    public function destroy(Pais $pais): RedirectResponse
    {
        $pais->delete();

        return redirect()->route('paises.index')
            ->with('sucesso', 'País removido com sucesso');
    }

    private function validar(Request $request, ?Pais $pais = null): array
    {
        return $request->validate([
            'siglaPais' => ['required', 'string', 'max:10', 'unique:paises,siglaPais'.($pais ? ','.$pais->id : '')],
            'nomePais' => ['required', 'string', 'max:100'],
            'quantidadeEstados' => ['required', 'integer', 'min:0'],
            'descricaoPais' => ['required', 'string', 'max:1000'],
        ], [
            'siglaPais.required' => 'Informe a sigla do país',
            'siglaPais.unique' => 'Já existe um país cadastrado com essa sigla',
            'nomePais.required' => 'Informe o nome do país',
            'quantidadeEstados.required' => 'Informe a quantidade de estados',
            'descricaoPais.required' => 'Informe a descrição do país',
        ]);
    }
}
