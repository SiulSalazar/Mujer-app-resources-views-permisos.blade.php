<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Historial;
use MongoDB\BSON\ObjectId;
use App\Models\Tickets;

class HistorialesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $historiales = Historial::find($id);
        \Log::info("id recibido: " . $id);
        if (!$historiales) {
            return response()->json(['error' => 'Historial no encontrado'], 404);
        }

        return response()->json($historiales, 200);
    }

    public function porTicket(Request $request, $ticketId)
    {
        // Obtener ticket
        $ticket = Tickets::find($ticketId);

        if (!$ticket || !isset($ticket->historiales) || count($ticket->historiales) === 0) {
            return response()->json([
                'data' => [],
                'message' => 'No hay historiales para este ticket'
            ]);
        }

        // Convertir IDs a ObjectId
        $objectIds = array_map(fn($id) => new ObjectId($id), $ticket->historiales);

        // Paginar historiales
        $historiales = Historial::whereIn('_id', $objectIds)
            ->orderBy('created_at', 'desc')
            ->paginate(5); // <-- número por página

        return response()->json($historiales);
    }

    public function show($id)
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {

        $historial = new Historial();
        $historial->evento = $request->input('evento');
        $historial->detalle = $request->input('detalle');
        $historial->fecha = $request->input('fecha');
        $historial->save();

        return response()->json($historial, 201);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
