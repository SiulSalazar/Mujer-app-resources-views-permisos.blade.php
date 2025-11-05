<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AtencionUserReciclaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
class AtencionUserReciclajeController extends Controller
{
    public function store(Request $request,$user)
{
    $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0017', 'write');
    
        if ($permisoRead == '1') {
            // Validar los datos de entrada
    $validator = Validator::make($request->all(), [
        'numtelf' => 'required|string',
        'correo' => 'required|email',
    ]);

    // Si la validación falla, retornar los errores
    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 400);
    }

    // Crear un nuevo registro
    $nuevoRegistro = new AtencionUserReciclaje();
    $nuevoRegistro->numtelf = $request->numtelf;
    $nuevoRegistro->correo = $request->correo;
    $nuevoRegistro->save();

    // Retornar la respuesta
    return response()->json(['message' => 'Registro creado correctamente', 'data' => $nuevoRegistro], 201);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
   
}

public function index($user)
{$permisosvalidate = new permisosvalidate;
    $permisoRead = $permisosvalidate->verificarPermiso($user, '0017', 'read');

    if ($permisoRead == '1') {
        $registros = AtencionUserReciclaje::all();
        return response()->json(['data' => $registros], 200);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }
    
}
public function datos()
{
    $registros = AtencionUserReciclaje::all();
    return response()->json(['data' => $registros], 200);
}


public function update(Request $request, $id,$user)
{
    $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0017', 'update');
    
        if ($permisoRead == '1') {
           // Buscar el registro por su ID
    $registro = AtencionUserReciclaje::find($id);
    if (!$registro) {
        return response()->json(['error' => 'Registro no encontrado'], 404);
    }

    // Validar los datos de entrada
    $validator = Validator::make($request->all(), [
        'numtelf' => 'required|string',
        'correo' => 'required|email',
    ]);

    // Si la validación falla, retornar los errores
    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 400);
    }

    // Actualizar los campos del registro
    $registro->numtelf = $request->numtelf;
    $registro->correo = $request->correo;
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
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0017', 'delete');
    
        if ($permisoRead == '1') {
           
    // Buscar el registro por su ID
    $registro = AtencionUserReciclaje::find($id);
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
