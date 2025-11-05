<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\artesReciclaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class ArtesReciclajeController extends Controller
{
    public function index($user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0015', 'read');

        if ($permisoRead == '1') {
            // Aquí va la lógica para verificar los permisosø
            $artesReciclaje = ArtesReciclaje::paginate(1);
            return response()->json([
                "result" => $artesReciclaje
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos()
    {
        // Aquí va la lógica para obtener todos los datos de artes reciclaje
        $artesReciclaje = ArtesReciclaje::all();
        return response()->json(
            $artesReciclaje,
            Response::HTTP_OK
        );
    }

    public function store(Request $request, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0015', 'write');

        if ($permisoRead == '1') {
            // Obtener los datos del request
            $imagen = $request->file('Imagen');
            $fechaEvento = $request->input('FechaEvento');
            $tipo = $request->input('Tipo');

            // Guardar la imagen y obtener la ruta
            $imagenPath = $imagen->store('artesreciclaje', 'public');

            // Crear y guardar el nuevo arte reciclaje
            $arteReciclaje = new ArtesReciclaje();
            $arteReciclaje->Imagen = $imagenPath;
            $arteReciclaje->FechaEvento = $fechaEvento;
            $arteReciclaje->Tipo = $tipo;
            $arteReciclaje->save();

            return response()->json(['result' => $arteReciclaje], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0015', 'update');

        if ($permisoRead == '1') {
            // Aquí va la lógica para actualizar un arte reciclaje existente
            $arteReciclaje = ArtesReciclaje::findOrFail($id);

            // Actualizar los campos del arte reciclaje con los datos de la solicitud
            $arteReciclaje->Imagen = $request->input('Imagen');
            $arteReciclaje->FechaEvento = $request->input('FechaEvento');
            $arteReciclaje->Tipo = $request->input('Tipo');

            // Guardar los cambios en el arte reciclaje
            $arteReciclaje->save();

            // Retornar la respuesta con el arte reciclaje actualizado
            return response()->json(['result' => $arteReciclaje], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0015', 'delete');

        if ($permisoRead == '1') {
            // Obtén el arte reciclaje que se va a eliminar
            $arteReciclaje = ArtesReciclaje::findOrFail($id);

            // Verifica si la ruta de la imagen está presente y es válida
            if (!empty($arteReciclaje->Imagen)) {
                // Construye la ruta completa del archivo
                $rutaArchivo = storage_path("app/public/{$arteReciclaje->Imagen}");

                // Intenta eliminar el archivo
                try {
                    // Verifica si el archivo existe antes de intentar eliminarlo
                    if (file_exists($rutaArchivo)) {
                        unlink($rutaArchivo);
                    }
                } catch (\Exception $e) {
                    // Captura y maneja cualquier excepción que ocurra durante la eliminación del archivo
                    return response()->json(['error' => 'Error al eliminar el archivo: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            }

            // Elimina el arte reciclaje de la base de datos
            $arteReciclaje->delete();

            return response()->json(['message' => 'Arte reciclaje eliminado correctamente'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function eventosFuturos()
    {
        // Aquí va la lógica para obtener los eventos futuros de artes reciclaje
        $fechaActual = Carbon::now(); // Obtiene la fecha y hora actual
        $artesFuturos = ArtesReciclaje::where('FechaEvento', '>=', $fechaActual->format('Y-m-d'))->get();

        return response()->json([
            "result" => $artesFuturos
        ], Response::HTTP_OK);
    }
}
