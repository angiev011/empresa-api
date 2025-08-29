<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
     use HasFactory;

    protected $table = 'empresas';

    protected $primaryKey = 'nit';
    public $incrementing = false;  
    protected $keyType = 'string';  

    protected $fillable = [
        'nit',
        'nombre',
        'direccion',
        'telefono',
        'estado',
    ];

    protected $casts = [
        'estado' => 'boolean',
    ];
}
