<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
	'produto_id',
	'nome',
	'descricao',
	'valor',
    'categoria_id'
	];
}
