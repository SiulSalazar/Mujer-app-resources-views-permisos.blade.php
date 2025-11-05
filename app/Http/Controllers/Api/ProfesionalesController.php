<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\profesionales;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class profesionalesController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0008', 'read');

        if ($permisoRead == '1') {
            $profesionales = profesionales::all();
            return response()->json([
                "result" => $profesionales
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos()
    {
        $profesionales = profesionales::all();
        return response()->json(
            $profesionales
        , Response::HTTP_OK);
    }
    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0008', 'write');

        if ($permisoWrite == '1') {
            $profesional = new profesionales(); // Asegúrate de cambiarlo si el nombre del modelo es diferente

            $profesional->Nombre = $request->input('Nombre');
            $profesional->Profesion = $request->input('Profesion');
            $profesional->Geolocalizacion = $request->input('Geolocalizacion');
            $profesional->Whatsapp = $request->input('Whatssap');
            $profesional->Correo = $request->input('Correo');

            // Verifica si se ha enviado un archivo de imagen
            if ($request->hasFile('Imagen')) {
                $imagen = $request->file('Imagen');
                // Guarda la imagen y obtén la ruta
                $imagenPath = $imagen->store('profesionales', 'public');
                $profesional->Imagen = $imagenPath;
            }

            $profesional->save();

            return response()->json(['result' => $profesional], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0008', 'update');

        if ($permisoUpdate == '1') {
            $profesional = profesionales::findOrFail($id); // Asegúrate de cambiarlo si el nombre del modelo es diferente

            $profesional->Nombre = $request->input('Nombre');
            $profesional->Profesion = $request->input('Profesion');
            $profesional->Geolocalizacion = $request->input('Geolocalizacion');
            $profesional->Whatsapp = $request->input('Whatssap');
            $profesional->Correo = $request->input('Correo');

            // Verifica si se ha enviado un archivo de imagen
            if ($request->hasFile('Imagen')) {
                $imagen = $request->file('Imagen');
                // Guarda la imagen y obtén la ruta
                $imagenPath = $imagen->store('profesionales', 'public');
                $profesional->Imagen = $imagenPath;
            }

            $profesional->save();

            return response()->json(['result' => $profesional], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0008', 'delete');

        if ($permisoDelete == '1') {
            // Obtén el evento que se va a eliminar
            $profesionales = profesionales::findOrFail($id);

            // Elimina el archivo de almacenamiento
            $rutaArchivo = storage_path("app/public/{$profesionales->Imagen}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }

            // Elimina el evento de la base de datos
            $profesionales->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
