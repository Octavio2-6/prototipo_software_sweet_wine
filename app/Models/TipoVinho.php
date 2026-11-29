<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoVinho extends Model
{
    protected $table = 'tipos_vinho';

    protected $fillable = ['nomeTipo', 'descricaoTipo'];

    public function vinhos()
    {
        return $this->hasMany(Vinho::class, 'codTipoVinho');
    }
}
