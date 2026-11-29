<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vinho extends Model
{
    protected $table = 'vinhos';

    protected $fillable = [
        'nomeVinho',
        'nacionalidadeVinho',
        'dataFabricacao',
        'dataValidade',
        'codDoFornecedor',
        'codTipoVinho',
    ];

    protected function casts(): array
    {
        return [
            'dataFabricacao' => 'date',
            'dataValidade' => 'date',
        ];
    }

    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Fornecedor::class, 'codDoFornecedor');
    }

    public function tipoVinho(): BelongsTo
    {
        return $this->belongsTo(TipoVinho::class, 'codTipoVinho');
    }
}
