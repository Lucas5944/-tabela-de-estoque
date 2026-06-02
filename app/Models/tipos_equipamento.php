<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\equipamentos;

class tipos_equipamento extends Model
{
    protected $table = 'tipos_equipamento';
    protected $fillable = ['nome'];

    public function equipamentos()
    {
        return $this->hasMany(equipamentos::class, 'tipo_equipamento_id');
    }
}
