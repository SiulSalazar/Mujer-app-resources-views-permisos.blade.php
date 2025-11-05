<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\creditos;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class creditoscontroller extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0003', 'read');

        if ($permisoRead == '1') {
            $creditos = creditos::all();
            return response()->json([
                "result" => $creditos
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos()
    {
        $creditos = creditos::all();
        return response()->json(
            $creditos
        , Response::HTTP_OK);
    }

    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0003', 'write');

        if ($permisoWrite == '1') {
            $credito = new creditos();

            $credito->institucion = $request->institucion;
            $credito->nombre = $request->nombre;

            $credito->save();

            return response()->json(['result' => $credito], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0003', 'update');

        if ($permisoUpdate == '1') {
            $credito = creditos::findOrFail($id);

            $credito->institucion = $request->institucion;
            $credito->nombre = $request->nombre;

            $credito->save();

            return response()->json(['result' => $credito], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0003', 'delete');

        if ($permisoDelete == '1') {
            creditos::destroy($id);
            return response()->json(['message' => "Deleted"], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
