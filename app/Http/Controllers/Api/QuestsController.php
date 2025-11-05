<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\quests;
use App\Models\dataquest;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class QuestsController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0004', 'read');

        if ($permisoRead == '1') {
            $quests = quests::all();
            return response()->json(['result' => $quests], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function datos()
    {
        $quests = quests::all();
        return response()->json($quests, Response::HTTP_OK);
    }
    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0004', 'write');

        if ($permisoWrite == '1') {
            $dataquest = new quests();

            $dataquest->Quest = $request->input('Quest');

            $respuestas = $request->input('Respuestas');
            $formattedRespuestas = [];

            foreach ($respuestas as $respuesta) {
                $formattedRespuestas[] = [
                    'Respuesta' => $respuesta['Respuesta'],
                    'Intervalo' => $respuesta['Intervalo']
                ];
            }

            $dataquest->Respuestas = $formattedRespuestas;

            $dataquest->save();

            return response()->json(['result' => $dataquest], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0004', 'update');

        if ($permisoUpdate == '1') {
            $dataquest = quests::findOrFail($id);

            $dataquest->Quest = $request->input('Quest');

            $respuestas = $request->input('Respuestas');
            $formattedRespuestas = [];

            foreach ($respuestas as $respuesta) {
                $formattedRespuestas[] = [
                    'Respuesta' => $respuesta['Respuesta'],
                    'Intervalo' => $respuesta['Intervalo']
                ];
            }

            $dataquest->Respuestas = $formattedRespuestas;

            $dataquest->save();

            return response()->json(['result' => $dataquest], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy1($id)
    {
        quests::destroy($id);
        return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
    }
    public function destroy($quest, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0004', 'delete');

        if ($permisoDelete == '1') {
            // Elimina todas las filas en la tabla quests con el mismo valor en el campo "Quest"
            quests::where('Quest', $quest)->delete();

            // Elimina todas las filas en la tabla dataquest con el mismo valor en el campo "Quest"
            dataquest::where('Quest', $quest)->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
