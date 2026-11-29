<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Fornecedor;
use App\Models\Pais;
use App\Models\TipoVinho;
use App\Models\User;
use App\Models\Vinho;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::factory(9)->create();

        $paisId = Pais::query()->updateOrCreate(
            ['siglaPais' => 'BR'],
            [
                'nomePais' => 'Brasil',
                'quantidadeEstados' => 27,
                'descricaoPais' => 'Maior produtor e mercado de vinho da América do Sul.',
            ],
        )->id;

        $estado = DB::table('estados')->where('siglaEstado', 'RS')->first();
        if ($estado === null) {
            $estadoId = DB::table('estados')->insertGetId([
                'siglaEstado' => 'RS',
                'nomeEstado' => 'Rio Grande do Sul',
                'regiaoEstado' => 'Sul',
                'descricaoEstado' => 'Principal região vitivinícola do Brasil.',
                'codPais' => $paisId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $estadoId = $estado->id;
        }

        $cidade = DB::table('cidades')->where('nomeCidade', 'Bento Gonçalves')->first();
        if ($cidade === null) {
            $cidadeId = DB::table('cidades')->insertGetId([
                'nomeCidade' => 'Bento Gonçalves',
                'descricaoCidade' => 'Centro da produção de vinho no Vale dos Vinhedos.',
                'quantidadePopulacional' => 123000,
                'codEstado' => $estadoId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $cidadeId = $cidade->id;
        }

        foreach ([
            ['nome' => 'Tintos', 'descricao' => 'Vinhos tintos encorpados e aromáticos.'],
            ['nome' => 'Brancos', 'descricao' => 'Vinhos brancos leves e frescos.'],
            ['nome' => 'Espumantes', 'descricao' => 'Vinhos com perlage e fermentação espumante.'],
        ] as $categoria) {
            Categoria::query()->updateOrCreate(
                ['nome' => $categoria['nome']],
                $categoria,
            );
        }

        $tipos = [];
        foreach ([
            ['nomeTipo' => 'Tinto seco', 'descricaoTipo' => 'Vinho tinto seco de corpo médio a encorpado.'],
            ['nomeTipo' => 'Branco suave', 'descricaoTipo' => 'Vinho branco suave e aromático.'],
            ['nomeTipo' => 'Espumante', 'descricaoTipo' => 'Vinho espumante produzido por fermentação secundária.'],
        ] as $tipo) {
            $tipos[] = TipoVinho::query()->updateOrCreate(
                ['nomeTipo' => $tipo['nomeTipo']],
                $tipo,
            );
        }

        $fornecedor = Fornecedor::query()->updateOrCreate(
            ['cnpjFornecedor' => '12.345.678/0001-90'],
            [
                'razaoSocial' => 'Adega Serra Gaúcha Ltda.',
                'nomeFantasia' => 'Adega Serra Gaúcha',
                'dataFundacao' => '1998-05-20',
                'telefoneFornecedor' => '(54) 3333-4444',
                'emailFornecedor' => 'contato@adegaserra.com.br',
                'enderecoFornecedor' => 'Rua das Videiras, 100',
                'cepFornecedor' => '95700-000',
                'codCidadeDoFornecedor' => $cidadeId,
            ],
        );

        foreach ([
            ['nomeVinho' => 'Cabernet Reserva', 'nacionalidadeVinho' => 'Brasil', 'dataFabricacao' => '2022-02-10', 'dataValidade' => '2032-02-10', 'codTipoVinho' => $tipos[0]->id],
            ['nomeVinho' => 'Chardonnay Elegance', 'nacionalidadeVinho' => 'Brasil', 'dataFabricacao' => '2023-03-15', 'dataValidade' => '2028-03-15', 'codTipoVinho' => $tipos[1]->id],
            ['nomeVinho' => 'Brut Tradition', 'nacionalidadeVinho' => 'Brasil', 'dataFabricacao' => '2024-01-05', 'dataValidade' => '2029-01-05', 'codTipoVinho' => $tipos[2]->id],
        ] as $vinho) {
            Vinho::query()->updateOrCreate(
                ['nomeVinho' => $vinho['nomeVinho']],
                [
                    ...$vinho,
                    'codDoFornecedor' => $fornecedor->id,
                ],
            );
        }
    }
}
