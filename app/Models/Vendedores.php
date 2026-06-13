<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendedores extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'nome',
        'email',
        'cpf',
        'forma_pagamento',
        'salario',
        'perc_comissao',
        'total_comissao',
    ];
}
