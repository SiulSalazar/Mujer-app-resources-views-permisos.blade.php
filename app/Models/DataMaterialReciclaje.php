<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class DataMaterialReciclaje extends Model
{
    use HasFactory;
    protected $connection='mongodb';
    protected $fillable = [
        'Material', // Agrega el atributo 'Material' a la lista de fillable
        'FG',
        'FP',
        // Agrega aquí otros atributos fillable si es necesario
    ];
}
