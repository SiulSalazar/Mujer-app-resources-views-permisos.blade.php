<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\mimate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MimateController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0007', 'read');

        if ($permisoRead == '1') {
            $mimates = mimate::all();
            return response()->json([
                "result" => $mimates
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function consulta(Request $request)
    {
        $tag = $request->input('tag');

        $mimates = mimate::where('Etiqueta', $tag)->get();

        return response()->json([
            "result" => $mimates
        ], Response::HTTP_OK);
    }

    public function datos()
    {
        $mimates = mimate::all();
        return response()->json(
            $mimates
        , Response::HTTP_OK);
    }

    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0007', 'write');

        if ($permisoWrite == '1') {
            $mimate = new mimate();

            $mimate->Nombre = $request->input('Nombre');
            $mimate->Geolocalizacion = $request->input('Geolocalizacion');
            $mimate->Whatsapp = $request->input('Whatsapp');
            $mimate->Correo = $request->input('Correo');
            $mimate->Etiqueta = $request->input('Etiqueta'); // Nuevo campo: Etiqueta
            $mimate->Descripcion = $request->input('Descripcion'); // Nuevo campo: Descripción
            $mimate->Enganche = $request->input('Enganche'); // Nuevo campo: Enganche

            // Verifica si se ha enviado un archivo de imagen1
            if ($request->hasFile('ImagenPresentacion')) {
                $imagen1 = $request->file('ImagenPresentacion');
                // Guarda la imagen1 y obtén la ruta
                $imagenPath1 = $imagen1->store('mimates', 'public');
                $mimate->ImagenPresentacion = $imagenPath1;
            }
            if ($request->hasFile('ImagenDescripcion')) {
                $imagen = $request->file('ImagenDescripcion');
                // Guarda la imagen y obtén la ruta
                $imagenPath = $imagen->store('mimates', 'public');
                $mimate->ImagenDescripcion = $imagenPath;
            }

            $mimate->save();

            return response()->json(['result' => $mimate], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0007', 'update');

        if ($permisoUpdate == '1') {
            $mimate = mimate::findOrFail($id);

            $mimate->Nombre = $request->input('Nombre');
            $mimate->Geolocalizacion = $request->input('Geolocalizacion');
            $mimate->Whatsapp = $request->input('Whatsapp');
            $mimate->Correo = $request->input('Correo');
            $mimate->Etiqueta = $request->input('Etiqueta'); // Nuevo campo: Etiqueta
            $mimate->Descripcion = $request->input('Descripcion'); // Nuevo campo: Descripción
            $mimate->Enganche = $request->input('Enganche'); // Nuevo campo: Enganche

            // Verifica si se ha enviado un archivo de imagen1
            if ($request->hasFile('Imagen')) {


                $imagen1 = $request->file('Imagen');
                // Guarda la imagen1 y obtén la ruta
                $imagenPath1 = $imagen1->store('mimates', 'public');
                $mimate->Imagen = $imagenPath1;
            }

            $mimate->save();

            return response()->json(['result' => $mimate], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0007', 'delete');

        if ($permisoDelete == '1') {
            // Obtén el mimate que se va a eliminar
            $mimate = mimate::findOrFail($id);

            // Elimina el archivo de almacenamiento
            $rutaArchivo = storage_path("app/public/{$mimate->ImagenDescripcion}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }
            $rutaArchivo = storage_path("app/public/{$mimate->ImagenPresentacion}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }

            // Elimina el mimate de la base de datos
            $mimate->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
