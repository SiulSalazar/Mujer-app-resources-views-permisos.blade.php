<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\rutas;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RutasController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0010', 'read');

        if ($permisoRead == '1') {
            $rutas = rutas::all();
            return response()->json([
                "result" => $rutas
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function datos()
    {
        $rutas = rutas::all();
        return response()->json(
            $rutas
        , Response::HTTP_OK);
    }
    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0010', 'write');

        if ($permisoWrite == '1') {
            // Asegúrate de tener los campos 'Imagen' y 'Contacto' configurados en tu formulario
            $nombre = $request->input('Nombre');
            $imagen = $request->file('Imagen');
            $contacto = $request->input('Contacto');

            // Guarda la imagen y obtén la ruta
            $imagenPath = $imagen->store('rutas', 'public');

            $ruta = new rutas();
            $ruta->Nombre = $nombre;
            $ruta->Imagen = $imagenPath;
            $ruta->Contacto = $contacto;

            $ruta->save();

            return response()->json(['result' => $ruta], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0010', 'update');

        if ($permisoUpdate == '1') {
            $ruta = rutas::findOrFail($id);
            $ruta->Nombre = $request->Nombre;
            $ruta->Imagen = $request->Imagen;
            $ruta->Contacto = $request->Contacto;

            $ruta->save();

            return response()->json(['result' => $ruta], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0010', 'delete');

        if ($permisoDelete == '1') {
            // Obtén el evento que se va a eliminar
            $rutas = rutas::findOrFail($id);

            // Elimina el archivo de almacenamiento
            $rutaArchivo = storage_path("app/public/{$rutas->Imagen}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }

            // Elimina el evento de la base de datos
            $rutas->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
