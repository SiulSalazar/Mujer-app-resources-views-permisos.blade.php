<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\sopaletras;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class sopaletrasController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0012', 'read');

        if ($permisoRead == '1') {
        $sopaletras = sopaletras::all();
        return response()->json([
            "result" => $sopaletras
        ], Response::HTTP_OK);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}
    public function datos()
    {
        $sopaletras = sopaletras::all();
        return response()->json(
             $sopaletras
        , Response::HTTP_OK);
    }
    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0012', 'write');

        if ($permisoWrite == '1') {
        // Asegúrate de tener los campos 'Imagen' y 'Contacto' configurados en tu formulario
        $imagen = $request->file('Imagen');
        $titulo = $request->input('Titulo');
        $palabras = $request->input('Palabras');
        // Guarda la imagen y obtén la sopaletras
        $imagenPath = $imagen->store('sopaletras', 'public');

        $sopaletras = new sopaletras();
        $formattedPalabras = [];

        foreach ($palabras as $palabra) {
            $formattedPalabras[] = [
                'Palabra' => $palabra
            ];
        }

        $sopaletras->Imagen = $imagenPath;
        $sopaletras->Titulo = $titulo;
        $sopaletras->Palabras = $formattedPalabras;
        $sopaletras->save();

        return response()->json(['result' => $sopaletras], Response::HTTP_CREATED);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    } }

    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0012', 'update');

        if ($permisoUpdate == '1') {
        $sopaletras = sopaletras::findOrFail($id);

        $sopaletras->Titulo = $request->input('Titulo');

        // Procesar y actualizar la ruta de la imagen si se proporciona
        if ($request->hasFile('Imagen')) {
            $imagen = $request->file('Imagen');
            $imagenPath = $imagen->storeAs('sopaletras', time() . '.' . $imagen->getClientOriginalExtension(), 'public');
            $sopaletras->Imagen = $imagenPath;
        }

        // Actualizar las palabras en el modelo si se proporcionan
        if ($request->has('Palabras')) {
            $palabras = $request->input('Palabras');
            $formattedPalabras = [];

            foreach ($palabras as $palabra) {
                $formattedPalabras[] = [


                    'Palabra' => $palabra,
                ];
            }

            $sopaletras->Palabras = $formattedPalabras;
        }

        $sopaletras->save();

        return response()->json(['result' => $sopaletras], Response::HTTP_OK);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}

    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0012', 'delete');

        if ($permisoDelete == '1') {
        // Obtén el evento que se va a eliminar
        $sopaletras = sopaletras::findOrFail($id);

        // Elimina el archivo de almacenamiento
        $rutaArchivo = storage_path("app/public/{$sopaletras->Imagen}");
        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        }

        // Elimina el evento de la base de datos
        $sopaletras->delete();

        return response()->json(['message' => 'Deleted'], Response::HTTP_OK);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}
}
