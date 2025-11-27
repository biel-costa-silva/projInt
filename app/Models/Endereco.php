<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    protected $fillable = [
	'endereco_id',
	'rua',
	'logradouro',
    'numero',
    'CEP',
    'user_id'
	];
}
