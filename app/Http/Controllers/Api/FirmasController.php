<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Firmas;
use App\Models\Historial;
use App\Models\Funcionarios;

class FirmasController extends Controller
{
    public function index()
    {
        return response()->json(Firmas::all());
    }

    public function create(Request $request)
    {
        $firma = new Firmas();

        $historial = Historial::create([
            'evento' => 'creación',
            'detalle' => 'Funcionario subió una firma'
        ]);

        $funcionario_peticion = $request->input('cedulaFuncionario');

        // Obtener archivo subido
        $archivo = $request->file('archivoFirma');
        // Nombre original del archivo (con extensión)
        $nombreOriginal = $archivo->getClientOriginalName();
        // Prefijo único para no sobrescribir otros archivos
        $nombreUnico = $funcionario_peticion . '_' . $nombreOriginal;

        // Guardar archivo con su nombre original+prefijo en storage/app/public/firmas
        $ruta_firma = $archivo->storeAs('firmas', $nombreUnico, 'public');

        $estado = $request->input('estadoFirma');

        // Guardar datos en la base
        $firma->funcionario_peticion = $funcionario_peticion;
        $firma->historiales = [$historial->_id];
        $firma->ruta_firma = $ruta_firma;
        $firma->estado = $estado;

        $firma->save();

        return response()->json([
            "message" => "Petición de firma creada exitosamente",
            "firma" => $firma
        ], 201);
    }

    public function datos(Request $request, $cedula)
    {
        $firma = Firmas::where('funcionario_peticion', $cedula)
                        ->where('estado', 'pendiente')
                        ->first();

        if ($firma) {
            return response()->json(['ruta_firma' => $firma->ruta_firma], Response::HTTP_OK);
        } else {
            return response()->json(['message' => 'No hay firmas pendientes para este funcionario.'], Response::HTTP_NOT_FOUND);
        }
    }

        public function updateFirma(Request $request, $cedula)
    {
        $funcionario = Funcionarios::where('cedula', $cedula)->first();
        $firma = Firmas::where('funcionario_peticion', $cedula)->where('estado', 'pendiente')->first();

        if (!$funcionario) {
            return response()->json(['message' => 'Funcionario no encontrado'], Response::HTTP_NOT_FOUND);
        }
        $ruta_firma = $request->input('firmaActual');
        $estadoFirma = $request->input('estadoFirma');

        if ($firma) {
            $firma->estado = $estadoFirma;
            $firma->save();
        } else {
            return response()->json(['message' => 'No hay firmas pendientes para este funcionario.'], Response::HTTP_NOT_FOUND);
        }
        if ($estadoFirma === 'actualizado') {
            $historial = Historial::create([
                'evento' => 'actualización',
                'detalle' => 'Firma actualizada por el funcionario'
            ]);
            $firma->historiales = array_merge($firma->historiales ?? [], [$historial->_id]);
            $firma->save();
        }
         // Crear un nuevo registro en el historial
        $historial = Historial::create([
            'evento' => 'actualización',
            'detalle' => 'Firma actualizada por el funcionario'
        ]);
        // Agregar el ID del nuevo historial al array de historiales del funcionario
        $funcionario->firma = $ruta_firma;
        $funcionario->save();
    }

}
