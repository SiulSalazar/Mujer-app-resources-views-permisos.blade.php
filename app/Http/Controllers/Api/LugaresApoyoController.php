<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\lugares_de_apoyo;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Controllers\Api\permisosvalidate;
use Illuminate\Support\Facades\Log;

class LugaresApoyoController extends Controller
{
    
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0006', 'read');

        if ($permisoRead == '1') {
            $lugaresDeApoyo = lugares_de_apoyo::all();
            return response()->json([
                "result" => $lugaresDeApoyo
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos()
    {
        $lugaresDeApoyo = lugares_de_apoyo::all();
        return response()->json(
            $lugaresDeApoyo
        , Response::HTTP_OK);
    }

    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0006', 'write');

        if ($permisoWrite == '1') {
            $lugarDeApoyo = new lugares_de_apoyo();

            $lugarDeApoyo->Nombre = $request->input('Nombre');
            $lugarDeApoyo->Geolocalizacion = $request->input('Geolocalizacion');
            $lugarDeApoyo->Whatsapp = $request->input('Whatsapp');
            $lugarDeApoyo->Correo = $request->input('Correo');

            // Verifica si se ha enviado un archivo de imagen
            if ($request->hasFile('Imagen')) {
                $imagen = $request->file('Imagen');
                // Guarda la imagen y obtén la ruta
                $imagenPath = $imagen->store('lugares_de_apoyo', 'public');
                $lugarDeApoyo->Imagen = $imagenPath;
            }

            $lugarDeApoyo->save();

            return response()->json(['result' => $lugarDeApoyo], Response::HTTP_CREATED);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0006', 'update');

        if ($permisoUpdate == '1') {
            $lugarDeApoyo = lugares_de_apoyo::findOrFail($id);

            $lugarDeApoyo->Nombre = $request->input('Nombre');
            $lugarDeApoyo->Geolocalizacion = $request->input('Geolocalizacion');
            $lugarDeApoyo->Whatsapp = $request->input('Whatsapp');
            $lugarDeApoyo->Correo = $request->input('Correo');

            // Verifica si se ha enviado un archivo de imagen
            if ($request->hasFile('Imagen')) {
                $imagen = $request->file('Imagen');
                // Guarda la imagen y obtén la ruta
                $imagenPath = $imagen->store('lugares_de_apoyo', 'public');
                $lugarDeApoyo->Imagen = $imagenPath;
            }

            $lugarDeApoyo->save();

            return response()->json(['result' => $lugarDeApoyo], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0006', 'delete');

        if ($permisoDelete == '1') {
            // Obtén el evento que se va a eliminar
            $lugares_de_apoyo = lugares_de_apoyo::findOrFail($id);

            // Elimina el archivo de almacenamiento
            $rutaArchivo = storage_path("app/public/{$lugares_de_apoyo->Imagen}");
            if (file_exists($rutaArchivo)) {
                unlink($rutaArchivo);
            }

            // Elimina el evento de la base de datos
            $lugares_de_apoyo->delete();

            return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
}
