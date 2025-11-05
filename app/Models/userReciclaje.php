<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class userReciclaje extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    protected $fillable = [
        'CI',
        'Correo',
        'Nombres',
        'Password',
        'Puntos',
        'Foto',
        'Estado',
        'Tipo',
        // Agrega aquí otros campos fillable si es necesario
    ];
}
