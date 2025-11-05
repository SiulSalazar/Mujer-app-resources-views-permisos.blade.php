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


    public function datos($nombre)
    {
        $versionApp = VersionApp::where('app', $nombre)->first();

        if ($versionApp) {
            return response()->json( $versionApp, Response::HTTP_OK);
        } else {
            return response()->json(["error" => "No se encontró la aplicación con el nombre proporcionado."], Response::HTTP_NOT_FOUND);
        }
    }


    public function store(Request $request)
    {
        // Validar los datos
        $request->validate([
            'app' => 'required|string',
            'urlIos' => 'required|string',
            'versionIos' => 'required|string',
            'urlAndroid' => 'required|string',
            'versionAndroid' => 'required|string',
        ]);

        // Crear una nueva instancia del modelo Mascota
        $versionApp = new VersionApp();
        $versionApp->app = $request->app;
        $versionApp->urlIos = $request->urlIos;
        $versionApp->versionIos = $request->versionIos;
        $versionApp->urlAndroid = $request->urlAndroid;
        $versionApp->versionAndroid = $request->versionAndroid;

        // Intentar guardar la mascota en la base de datos
        try {
            $versionApp->save();
            return response()->json(['message' => 'Version App Registrada', 'mascota' => $versionApp], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            // Manejar errores
            return response()->json(['message' => 'Error al registrar la Version App', 'error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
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
