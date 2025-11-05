<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\dataquest;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DataQuestController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0005', 'read');

        if ($permisoRead == '1') {
            $dataquestes = dataquest::all();
            return response()->json([
                "result" => $dataquestes
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function consultaPorQuest(Request $request)
    {
        $quest = $request->input('quest');

        // Utiliza la función where para filtrar por el valor de 'Quest'
        $dataquestes = Dataquest::where('Quest', $quest)->get();

        return response()->json(
             $dataquestes
        , Response::HTTP_OK);
    }
    public function datos()
    {
        $dataquestes = dataquest::all();
        return response()->json(
            $dataquestes
        , Response::HTTP_OK);
    }

    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0005', 'write');

        if ($permisoWrite == '1') {
            $dataquest = new dataquest();

            $dataquest->Quest = $request->input('Quest');
            $dataquest->Pregunta = $request->input('Pregunta');
            $dataquest->Frase = $request->input('Frase');

            $respuestas = $request->input('Respuestas');
            $formattedRespuestas = [];

            foreach ($respuestas as $respuesta) {
                $formattedRespuestas[] = [
                    'Respuesta' => $respuesta['Respuesta'],
                    'Valor' => $respuesta['Valor']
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
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0005', 'update');

        if ($permisoUpdate == '1') {
            $dataquest = dataquest::findOrFail($id);

            $dataquest->Quest = $request->input('Quest');
            $dataquest->Pregunta = $request->input('Pregunta');
            $dataquest->Frase = $request->input('Frase');

            $respuestas = $request->input('Respuestas');
            $formattedRespuestas = [];

            foreach ($respuestas as $respuesta) {
                $formattedRespuestas[] = [
                    'Respuesta' => $respuesta['Respuesta'],
                    'Valor' => $respuesta['Valor']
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

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0005', 'delete');

        if ($permisoDelete == '1') {
            dataquest::destroy($id);
            return response()->json(['message' => "Deleted"], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
