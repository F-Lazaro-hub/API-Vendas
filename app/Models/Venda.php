<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venda extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'produto_id',
        'vendedor_id',
        'quantidade',
        'valor'
    ];
}
