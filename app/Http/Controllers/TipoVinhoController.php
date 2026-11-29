<?php

namespace App\Http\Controllers;

use App\Models\TipoVinho;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TipoVinhoController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = $request->string('pesquisa')->toString();
        $tiposVinho = TipoVinho::query()
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where('nomeTipo', 'like', "%{$pesquisa}%")
                    ->orWhere('descricaoTipo', 'like', "%{$pesquisa}%");
            })
            ->orderBy('nomeTipo')
            ->paginate(10)
            ->withQueryString();

        return view('tipos-vinho.index', compact('tiposVinho'));
    }

    public function create(): View
    {
        return view('tipos-vinho.create');
    }

    public function store(Request $request): RedirectResponse
    {
        TipoVinho::create($this->validar($request));

        return redirect()->route('tipos-vinho.index')
            ->with('sucesso', 'Tipo de vinho cadastrado com sucesso');
    }

    public function show(TipoVinho $tipoVinho): View
    {
        return view('tipos-vinho.show', compact('tipoVinho'));
    }

    public function edit(TipoVinho $tipoVinho): View
    {
        return view('tipos-vinho.edit', compact('tipoVinho'));
    }

    public function update(Request $request, TipoVinho $tipoVinho): RedirectResponse
    {
        $tipoVinho->update($this->validar($request));

        return redirect()->route('tipos-vinho.index')
            ->with('sucesso', 'Tipo de vinho atualizado com sucesso');
    }

    public function destroy(TipoVinho $tipoVinho): RedirectResponse
    {
        $tipoVinho->delete();

        return redirect()->route('tipos-vinho.index')
            ->with('sucesso', 'Tipo de vinho removido com sucesso');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nomeTipo' => ['required', 'string', 'max:100'],
            'descricaoTipo' => ['required', 'string', 'max:1000'],
        ], [
            'nomeTipo.required' => 'Informe o nome do tipo',
            'descricaoTipo.required' => 'Informe a descrição do tipo',
        ]);
    }
}
