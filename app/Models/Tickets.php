<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class Tickets extends Model
{
    use HasFactory;
    protected $connection='mongodb';

    protected $collection = 'tickets';

    protected $casts = [
    'ruta_imagenes' => 'array',
    ];
    
    protected $fillable = [
        'descripcion',
        'funcionario',
        'modulo',
        'estado',
        'historial', // array de IDs
        'imagenes'   // array de IDs
    ];

    
}
