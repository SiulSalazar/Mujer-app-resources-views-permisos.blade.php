<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\funciones;
use App\Models\permisos;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class funcioneservices extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0013', 'read');

        if ($permisoRead == '1') {
            $funciones = funciones::all();
            return response()->json([
                "result" => $funciones
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }



    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0013', 'write');

        if ($permisoWrite == '1') {
            $codigoExistente = funciones::where('codigo', $request->codigo)->exists();

            if ($codigoExistente) {
                // El código ya existe, retornar un error
                return response()->json(['error' => 'El código ya existe'], Response::HTTP_CONFLICT);
            }

            // El código no existe, crear la nueva función
            $nuevaFuncion = new funciones();
            $nuevaFuncion->codigo = $request->codigo;
            $nuevaFuncion->nombre = $request->nombre;
            $nuevaFuncion->save();

            return response()->json(['result' => $nuevaFuncion], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0013', 'update');

        if ($permisoUpdate == '1') {
            $funcion = funciones::findOrFail($id);

            $funcion->codigo = $request->codigo;
            $funcion->nombre = $request->nombre;

            $funcion->save();

            return response()->json(['result' => $funcion], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($codigo, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0013', 'delete');

        if ($permisoDelete == '1') {
            // Encuentra y elimina la función por el código
            $funcion = funciones::where('codigo', $codigo)->first();

            if ($funcion) {
                // Elimina la función
                $funcion->delete();

                // Elimina los permisos asociados a ese código
                permisos::where('codigo', $codigo)->delete();

                return response()->json(['message' => "Deleted"], Response::HTTP_OK);
            }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
