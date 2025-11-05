<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VersionApp;
use Symfony\Component\HttpFoundation\Response;

class VersionAppController extends Controller
{
    public function index()
    {
        $versionApp = VersionApp::all();
        return response()->json(["result" => $versionApp], Response::HTTP_OK);
    }


    public function datos(Request $request)
    {
        $nombre = $request->query('nombre');

        if (!$nombre) {
            return response()->json([
                "error" => "El parámetro 'nombre' es obligatorio."
            ], Response::HTTP_BAD_REQUEST);
        }

        $versionApp = VersionApp::where('nombre', 'like', '%' . $nombre . '%')->get();

        return response()->json(["result" => $versionApp], Response::HTTP_OK);
    }


    public function store(Request $request)
    {
        // Validar los datos
        $request->validate([
            'app' => 'required|string',
            'version' => 'required|string',
            'android' => 'required|string',
            'iphone' => 'required|string',
        ]);

        // Crear una nueva instancia del modelo Mascota
        $versionApp = new VersionApp();
        $versionApp->app = $request->nombre;
        $versionApp->version = $request->especie;
        $versionApp->android = $request->raza;
        $versionApp->iphone = $request->sexo;

        // Intentar guardar la mascota en la base de datos
        try {
            $versionApp->save();
            return response()->json(['message' => 'Mascota registrada correctamente', 'mascota' => $versionApp], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            // Manejar errores
            return response()->json(['message' => 'Error al registrar la mascota', 'error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }








    }

    public function update(Request $request, $id)
    {
        // Implementa el método update según tus necesidades
        $versionApp = VersionApp::findOrFail($id);

        // Actualizar los campos de la mascota según los datos recibidos
        $versionApp->nombre = $request->nombre;
        $versionApp->especie = $request->especie;
        $versionApp->raza = $request->raza;
        $versionApp->sexo = $request->sexo;
        $versionApp->fecha_nacimiento = $request->fecha_nacimiento;

        // Guardar los cambios
        $versionApp->save();

        return response()->json(['result' => $versionApp], Response::HTTP_OK);
    }

    public function destroy($id)
    {
        // Eliminar la mascota
        VersionApp::destroy($id);
        return response()->json(['result' => 'Mascota eliminada correctamente'], Response::HTTP_OK);
    }
}
