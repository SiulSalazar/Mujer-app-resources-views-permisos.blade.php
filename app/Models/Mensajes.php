<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class Mensajes extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';
    protected $collection = 'mensajes';
    protected $fillable = [
        'ticket_id',
        'remitente',
        'destinatario',
        'contenido',
        'fecha_envio',
        'estado'
    ];
}
