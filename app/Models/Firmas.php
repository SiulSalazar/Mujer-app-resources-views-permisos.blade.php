<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class Firmas extends Model
{
    use HasFactory;
    protected $connection='mongodb';

    protected $fillable = [
        'funcionario_peticion',
        'historiales',
        'ruta_firma',
        'estado' // pendiente, aprobada, rechazada
    ];
}
