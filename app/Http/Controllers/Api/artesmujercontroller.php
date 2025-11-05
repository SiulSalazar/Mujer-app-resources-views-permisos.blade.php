<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\artesmujer;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class artesmujercontroller extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0001', 'read');

        if ($permisoRead == '1') {
            $artesmujeres = artesmujer::all();
            return response()->json([
                "result" => $artesmujeres
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function datos()
    {
        $artesmujeres = artesmujer::all();
        return response()->json(
            $artesmujeres,
            Response::HTTP_OK
        );
    }
    


    public function store(Request $request, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0001', 'write');

        if ($permisoWrite == '1') {
            // Asegúrate de tener el campo 'Imagen' configurado como tipo 'file' en tu formulario
            $imagen = $request->file('Imagen');
            $fechaevento = $request->input('FechaEvento');

            // Guarda la imagen y obtén la ruta
            $imagenPath = $imagen->store('artesmujer', 'public');

            $artesmujer = new artesmujer();

            $artesmujer->Imagen = $imagenPath;
            $artesmujer->FechaEvento = $fechaevento;

            $artesmujer->save();

            return response()->json(['result' => $artesmujer], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0001', 'update');

        if ($permisoUpdate == '1') {
            $artesmujer = artesmujer::findOrFail($id);

            $artesmujer->Imagen = $request->Imagen;
            $artesmujer->Fechaartesmujer = $request->Fechaartesmujer;

            $artesmujer->save();

            return response()->json(['result' => $artesmujer], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0001', 'delete');

        if ($permisoDelete == '1') {
            // Obtén el evento que se va a eliminar
            $artesmujer = artesmujer::findOrFail($id);

            // Elimina el archivo de almacenamiento
            $rutaArchivo = storage_path("app/public/{$artesmujer->Imagen}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }

            // Elimina el evento de la base de datos
            $artesmujer->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function eventosFuturos()
    {
        $fechaActual = Carbon::now(); // Obtiene la fecha y hora actual
        $artesFuturos = artesmujer::where('FechaEvento', '>=', $fechaActual->format('Y-m-d'))->get();

        return response()->json([
            "result" => $artesFuturos
        ], Response::HTTP_OK);
    }
}
