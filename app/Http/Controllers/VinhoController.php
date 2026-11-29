<?php

namespace App\Http\Controllers;

use App\Models\Fornecedor;
use App\Models\TipoVinho;
use App\Models\Vinho;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VinhoController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = $request->string('pesquisa')->toString();
        $vinhos = Vinho::query()
            ->with(['fornecedor', 'tipoVinho'])
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where('nomeVinho', 'like', "%{$pesquisa}%")
                    ->orWhere('nacionalidadeVinho', 'like', "%{$pesquisa}%");
            })
            ->orderBy('nomeVinho')
            ->paginate(10)
            ->withQueryString();

        return view('vinhos.index', compact('vinhos'));
    }

    public function create(): View
    {
        $fornecedores = Fornecedor::orderBy('nomeFantasia')->get();
        $tiposVinho = TipoVinho::orderBy('nomeTipo')->get();

        return view('vinhos.create', compact('fornecedores', 'tiposVinho'));
    }

    public function store(Request $request): RedirectResponse
    {
        Vinho::create($this->validar($request));

        return redirect()->route('vinhos.index')
            ->with('sucesso', 'Vinho cadastrado com sucesso');
    }

    public function show(Vinho $vinho): View
    {
        $vinho->load(['fornecedor', 'tipoVinho']);

        return view('vinhos.show', compact('vinho'));
    }

    public function edit(Vinho $vinho): View
    {
        $fornecedores = Fornecedor::orderBy('nomeFantasia')->get();
        $tiposVinho = TipoVinho::orderBy('nomeTipo')->get();

        return view('vinhos.edit', compact('vinho', 'fornecedores', 'tiposVinho'));
    }

    public function update(Request $request, Vinho $vinho): RedirectResponse
    {
        $vinho->update($this->validar($request));

        return redirect()->route('vinhos.index')
            ->with('sucesso', 'Vinho atualizado com sucesso');
    }

    public function destroy(Vinho $vinho): RedirectResponse
    {
        $vinho->delete();

        return redirect()->route('vinhos.index')
            ->with('sucesso', 'Vinho removido com sucesso');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nomeVinho' => ['required', 'string', 'max:150'],
            'nacionalidadeVinho' => ['required', 'string', 'max:100'],
            'dataFabricacao' => ['required', 'date'],
            'dataValidade' => ['required', 'date', 'after_or_equal:dataFabricacao'],
            'codDoFornecedor' => ['required', 'integer', 'exists:fornecedores,id'],
            'codTipoVinho' => ['required', 'integer', 'exists:tipos_vinho,id'],
        ], [
            'nomeVinho.required' => 'Informe o nome do vinho',
            'nacionalidadeVinho.required' => 'Informe a nacionalidade do vinho',
            'dataFabricacao.required' => 'Informe a data de fabricação',
            'dataValidade.after_or_equal' => 'A validade não pode ser anterior à fabricação',
            'codDoFornecedor.exists' => 'Selecione um fornecedor válido',
            'codTipoVinho.exists' => 'Selecione um tipo válido',
        ]);
    }
}
