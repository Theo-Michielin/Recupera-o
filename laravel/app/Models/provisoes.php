<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provisoes extends Model
{
    protected $table = 'provisoes';

    protected $fillable = [
        'usuario_id',
        'nome',
        'descricao',
        'modo',
        'valor',
        'vencimento',
        'frequencia',
        'datainicio',
        'datafim'
    ];

    protected $casts = [
        'valor' => 'float',
        'datainicio' => 'date',
        'datafim' => 'date',
    ];
}