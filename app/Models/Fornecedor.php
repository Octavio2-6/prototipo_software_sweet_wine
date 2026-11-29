<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    protected $table = 'fornecedores';

    protected $fillable = [
        'cnpjFornecedor',
        'razaoSocial',
        'nomeFantasia',
        'dataFundacao',
        'telefoneFornecedor',
        'emailFornecedor',
        'enderecoFornecedor',
        'cepFornecedor',
        'codCidadeDoFornecedor',
    ];

    public function vinhos()
    {
        return $this->hasMany(Vinho::class, 'codDoFornecedor');
    }
}
