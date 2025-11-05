<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class RecicladoresReciclaje extends Model
{
    use HasFactory;
    protected $connection='mongodb';

    protected $guarded = [
        // Campos que no se deben permitir para la asignación masiva
    ];
}
