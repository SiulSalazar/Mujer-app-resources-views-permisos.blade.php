<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataMaterialReciclaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
class DataMaterialReciclajeController extends Controller
{
    public function store(Request $request,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0022', 'write');
    
        if ($permisoRead == '1') {
           
        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'Material' => 'required|string',
            'PuntosFG' => 'required|numeric',
            'PuntosFP' => 'required|numeric',
        ]);

        // Si la validación falla, retornar los errores
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        // Crear un nuevo registro
        $nuevoRegistro = new DataMaterialReciclaje();
        $nuevoRegistro->Material = $request->Material;
        $nuevoRegistro->PuntosFG = $request->PuntosFG;
        $nuevoRegistro->PuntosFP = $request->PuntosFP;
        $nuevoRegistro->save();

        // Retornar la respuesta
        return response()->json(['message' => 'Registro creado correctamente', 'data' => $nuevoRegistro], 201);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }

    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0022', 'read');
    
        if ($permisoRead == '1') {
           
        $registros = DataMaterialReciclaje::all();
        return response()->json(['data' => $registros], 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }

    public function datos()
    {
        $registros = DataMaterialReciclaje::all();
        return response()->json(['data' => $registros], 200);
    }

    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0022', 'update');
    
        if ($permisoRead == '1') {
           
        // Buscar el registro por su ID
        $registro = DataMaterialReciclaje::find($id);
        if (!$registro) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'Material' => 'required|string',
            'PuntosFG' => 'required|numeric',
            'PuntosFP' => 'required|numeric',
        ]);

        // Si la validación falla, retornar los errores
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        // Actualizar los campos del registro
        $registro->Material = $request->Material;
        $registro->PuntosFG = $request->PuntosFG;
        $registro->PuntosFP = $request->PuntosFP;
        $registro->save();

        // Retornar la respuesta
        return response()->json(['message' => 'Registro actualizado correctamente', 'data' => $registro], 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }

    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0022', 'delete');
    
        if ($permisoRead == '1') {
           
        // Buscar el registro por su ID
        $registro = DataMaterialReciclaje::find($id);
        if (!$registro) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        // Eliminar el registro
        $registro->delete();

        // Retornar la respuesta
        return response()->json(['message' => 'Registro eliminado correctamente'], 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }
}
