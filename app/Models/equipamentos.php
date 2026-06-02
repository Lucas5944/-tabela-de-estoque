<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\tipos_equipamento;

class equipamentos extends Model
{
    protected $fillable = [
        'tipo_equipamento_id',
        'fabricante',
        'processador',
        'memoria_ram',
        'armazenamento',
        'tamanho_tela',
        'sistema_operacional',
        'tensao',
        'cor',
        'conectividade',
        'quantidade_estoque',
        'estoque_minimo_alerta',
    ];

    public function tipoEquipamento()
    {
        return $this->belongsTo(tipos_equipamento::class, 'tipo_equipamento_id');
    }

    public function getEstoqueBaixoAttribute()
    {
        return $this->quantidade_estoque <= $this->estoque_minimo_alerta;
    }
}
