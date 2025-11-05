<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Mensajes;

class MensajesController extends Controller
{
    public function notif($ticketId)
    {
        $mensajes = Mensajes::where('ticket_id', $ticketId)->get();

        return response()->json($mensajes);
    }

    public function index($ticketId)
    {
        // Buscar mensajes del ticket
        $mensajes = Mensajes::where('ticket_id', $ticketId)->get();

        // Siempre devolver un 200 con el array (aunque esté vacío)
        return response()->json($mensajes, 200);
    }

    public function store(Request $request, $ticketId)
    {
        /*$request->validate([
            'contenido' => 'required|string',
            'remitente' => 'required|string'
        ]);*/

        $mensaje = new Mensajes();
        $mensaje->ticket_id = $ticketId;
        $mensaje->remitente = $request->input('remitente'); // ahora sí
        $mensaje->contenido = $request->input('contenido');
        $mensaje->estado = 'pendiente'; 
        $mensaje->save();

        return response()->json($mensaje, Response::HTTP_CREATED);
    }

}
