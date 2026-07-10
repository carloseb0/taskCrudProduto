<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produto extends Model
{
    use SoftDeletes;

    protected $table = 'produtos';

    protected $fillable = [
        'codigo',
        'descricao',
        'nome',
        'valor',
        'quantidade'
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'deleted_at' => 'datetime'
    ];
}