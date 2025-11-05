<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\articulos;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class ArticulosController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0011', 'read');

        if ($permisoRead == '1') {
            $articulos = articulos::all();
            return response()->json([
                "result" => $articulos
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
   

    public function datos()
    {
        $articulos = articulos::all();
        return response()->json(
            $articulos,
            Response::HTTP_OK
        );
    }
    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0011', 'write');

        if ($permisoWrite == '1') {
            $articulo = new articulos();

            $articulo->Articulo = $request->Articulo;
            $articulo->Descripcion = $request->Descripcion;

            $articulo->save();

            return response()->json(['result' => $articulo], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0011', 'update');

        if ($permisoUpdate == '1') {
            $articulo = articulos::findOrFail($id);

            $articulo->Articulo = $request->Articulo;
            $articulo->Descripcion = $request->Descripcion;

            $articulo->save();

            return response()->json(['result' => $articulo], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0011', 'delete');

        if ($permisoDelete == '1') {
            articulos::destroy($id);
            return response()->json(['message' => "Deleted"], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
