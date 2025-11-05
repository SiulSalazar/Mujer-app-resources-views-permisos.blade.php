<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Estados;

class EstadosController extends Controller
{
    public function index()
    {
        $estados = Estados::all();
        return response()->json($estados);
    }
}
