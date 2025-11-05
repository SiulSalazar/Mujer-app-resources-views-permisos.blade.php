<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class Act_contrasenias extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $collection = 'act_contrasenias'; // opcional, por claridad

    protected $fillable = [
        'funcionario_id',
        'contrasenia_nueva',
        'estado',
        'historial' // array de IDs
    ];
}
