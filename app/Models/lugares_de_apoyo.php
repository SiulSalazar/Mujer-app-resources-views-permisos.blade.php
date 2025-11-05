<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
//use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class lugares_de_apoyo extends Model
{
    use HasFactory;
    protected $connection='mongodb';
}
