<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\permisos;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class permisosuser extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0014', 'read');

        if ($permisoRead == '1') {
            $permisos = permisos::all();
            return response()->json([
                "result" => $permisos
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }



    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0014', 'write');

        if ($permisoWrite == '1') {
            // Verifica si ya existe un registro con el mismo user y codigo
            $existingPermission = permisos::where('user', $request->user)
                ->where('codigo', $request->codigo)
                ->first();

            // Si ya existe, devuelve un error
            if ($existingPermission) {
                return response()->json(['error' => 'Ya existe un permiso con el mismo usuario y código.'], Response::HTTP_CONFLICT);
            }

            // Si no existe, crea el nuevo permiso
            $permiso = new permisos();

            $permiso->codigo = $request->codigo;
            $permiso->user = $request->user;
            $permiso->read = $request->read;
            $permiso->write = $request->write;
            $permiso->update = $request->update;
            $permiso->delete = $request->delete;

            $permiso->save();

            return response()->json(['result' => $permiso], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0014', 'update');

        if ($permisoUpdate == '1') {
            $permiso = permisos::findOrFail($id);

            $permiso->codigo = $request->codigo;
            $permiso->user = $request->user;
            $permiso->read = $request->read;
            $permiso->write = $request->write;
            $permiso->update = $request->update;
            $permiso->delete = $request->delete;

            $permiso->save();

            return response()->json(['result' => $permiso], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0014', 'delete');

        if ($permisoDelete == '1') {
            permisos::destroy($id);
            return response()->json(['message' => "Deleted"], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
