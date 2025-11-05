<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RankingReciclaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\userReciclaje;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class RankingReciclajeController extends Controller
{
    public function downloadTopRankingsPdf()
    {
        // Consulta para obtener los 5 usuarios con más puntos por cada tipo desde la tabla RankingReciclaje
        $topUsers = RankingReciclaje::orderBy('tipo')
            ->orderByDesc('puntos')
            ->get()
            ->groupBy('tipo')
            ->map(function ($group) {
                return $group->take(5);
            });

        // Generar el PDF usando la vista Blade
        $pdf = PDF::loadView('Rankingpdf', ['topUsers' => $topUsers]);

        // Mostrar el PDF en el navegador
        return $pdf->stream('top_rankings_reciclaje.pdf');
    }
    public function store($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0023', 'write');

        if ($permisoRead == '1') {
            try {
                // Borrar todos los registros existentes de RankingReciclaje
                RankingReciclaje::truncate();

                // Obtener todos los usuarios de reciclaje
                $usuarios = UserReciclaje::all();

                // Iterar sobre cada usuario y almacenar sus puntos
                foreach ($usuarios as $usuario) {
                    $nuevoRegistro = new RankingReciclaje();
                    $nuevoRegistro->puntos = $usuario->Puntos;
                    $nuevoRegistro->CI = $usuario->CI;
                    $nuevoRegistro->Nombres = $usuario->Nombres;
                    $nuevoRegistro->tipo = $usuario->Tipo;
                    $nuevoRegistro->correo = $usuario->Correo;
                    $nuevoRegistro->save();
                }

                return response()->json(['message' => 'Puntos almacenados correctamente para todos los usuarios'], Response::HTTP_CREATED);
            } catch (\Exception $exception) {
                // Manejo de errores: Otro tipo de excepción (Error 500)
                Log::error('Error 500: ' . $exception->getMessage());
                return response()->json(['error' => 'Ha ocurrido un error interno'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }
    public function index($user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0023', 'read');

        if ($permisoRead == '1') {
            $registros = RankingReciclaje::all();
            return response()->json(['data' => $registros], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function datos()
    {
        $registros = RankingReciclaje::all();
        return response()->json(['data' => $registros], Response::HTTP_OK);
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0023', 'update');

        if ($permisoRead == '1') {
            $registro = RankingReciclaje::find($id);
            if (!$registro) {
                return response()->json(['error' => 'Registro no encontrado'], Response::HTTP_NOT_FOUND);
            }

            // Actualizar los campos del registro
            $registro->puntos = $request->Puntos;
            $registro->CI = $request->CI;
            $registro->Nombres = $request->Nombres;
            $registro->tipo = $request->Tipo;
            $registro->correo = $request->Correo;

            // Guardar los cambios
            $registro->save();

            return response()->json(['data' => $registro], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0023', 'delete');

        if ($permisoRead == '1') {
            $registro = RankingReciclaje::find($id);
            if (!$registro) {
                return response()->json(['error' => 'Registro no encontrado'], Response::HTTP_NOT_FOUND);
            }

            // Eliminar el registro
            $registro->delete();

            return response()->json(['message' => 'Registro eliminado correctamente'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }
}
