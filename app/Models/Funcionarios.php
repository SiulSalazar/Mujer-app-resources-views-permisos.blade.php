<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class Funcionarios extends Model
{
    use HasFactory;
    protected $connection='mongodb';

    protected $fillable = [
        'cedula',
        'nombres',
        'apellidos',
        'firma',
        'usuario_egob'
    ];
}
