<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\eventos;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class EventosController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0002', 'read');

        if ($permisoRead == '1') {
            $eventos = eventos::all();
            return response()->json([
                "result" => $eventos
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos()
    {
        $eventos = eventos::all();
        return response()->json(
            $eventos,
            Response::HTTP_OK
        );
    }

    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0002', 'write');

        if ($permisoWrite == '1') {
            // Asegúrate de tener el campo 'Imagen' configurado como tipo 'file' en tu formulario
            $imagen = $request->file('Imagen');
            $fechaEvento = $request->input('FechaEvento');

            // Guarda la imagen y obtén la ruta
            $imagenPath = $imagen->store('eventos', 'public');

            $evento = new eventos();

            $evento->Imagen = $imagenPath;
            $evento->FechaEvento = $fechaEvento;

            $evento->save();

            return response()->json(['result' => $evento], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0002', 'update');

        if ($permisoUpdate == '1') {
            $evento = eventos::findOrFail($id);

            // Asegúrate de manejar la subida de imágenes si es necesario
            if ($request->hasFile('Imagen')) {
                $imagen = $request->file('Imagen');
                $imagenPath = $imagen->store('eventos', 'public');
                $evento->Imagen = $imagenPath;
            }

            $fechaEvento = $request->input('FechaEvento');
            $evento->FechaEvento = $fechaEvento;

            $evento->save();

            return response()->json(['result' => $evento], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0002', 'delete');

        if ($permisoDelete == '1') {
            // Obtén el evento que se va a eliminar
            $evento = eventos::findOrFail($id);

            // Elimina el archivo de almacenamiento
            $rutaArchivo = storage_path("app/public/{$evento->Imagen}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }

            // Elimina el evento de la base de datos
            $evento->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function eventosFuturos()
    {
        $fechaActual = Carbon::now(); // Obtiene la fecha y hora actual
        $eventosFuturos = eventos::where('FechaEvento', '>=', $fechaActual->format('Y-m-d'))->get();

        return response()->json([
            "result" => $eventosFuturos
        ], Response::HTTP_OK);
    }
}
