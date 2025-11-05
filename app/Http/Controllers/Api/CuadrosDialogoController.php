<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CuadrosDialogoReciclaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class CuadrosDialogoController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0019', 'read');
    
        if ($permisoRead == '1') {
           // Obtener todos los cuadros de diálogo
        $cuadros = CuadrosDialogoReciclaje::all();

        // Retornar la lista de cuadros de diálogo en formato JSON
        return response()->json($cuadros, 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

        
    }
    public function datos()
    {
        // Obtener todos los cuadros de diálogo
        $cuadros = CuadrosDialogoReciclaje::all();

        // Retornar la lista de cuadros de diálogo en formato JSON
        return response()->json($cuadros, 200);
    }

    public function store(Request $request,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0019', 'write');
    
        if ($permisoRead == '1') {
           // Validar los datos de entrada
        $request->validate([
            'Nombre' => 'required|string',
            'Descripcion' => 'required|string',
            'Interfaz' => 'required|string'
        ]);

        // Crear un nuevo cuadro de diálogo
        $cuadro = CuadrosDialogoReciclaje::create([
            'Nombre' => $request->input('Nombre'),
            'Descripcion' => $request->input('Descripcion'),
            'Interfaz' => $request->input('Interfaz')
        ]);

        // Retornar la respuesta con el cuadro de diálogo creado
        return response()->json($cuadro, 201);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

        
    }

    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0019', 'update');
    
        if ($permisoRead == '1') {
           
        // Validar los datos de entrada
        $request->validate([
            'Nombre' => 'string',
            'Descripcion' => 'string',
            'Interfaz' => 'string'
        ]);

        // Buscar el cuadro de diálogo por su ID
        $cuadro = CuadrosDialogoReciclaje::findOrFail($id);

        // Actualizar los campos del cuadro de diálogo si los nuevos valores están presentes en la solicitud
        if ($request->has('Nombre')) {
            $cuadro->Nombre = $request->input('Nombre');
        }
        if ($request->has('Descripcion')) {
            $cuadro->Descripcion = $request->input('Descripcion');
        }
        if ($request->has('Interfaz')) {
            $cuadro->Interfaz = $request->input('Interfaz');
        }

        // Guardar los cambios en el cuadro de diálogo
        $cuadro->save();

        // Retornar la respuesta con el cuadro de diálogo actualizado
        return response()->json($cuadro, 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }

    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0019', 'delete');
    
        if ($permisoRead == '1') {
            // Buscar el cuadro de diálogo por su ID
        $cuadro = CuadrosDialogoReciclaje::findOrFail($id);

        // Eliminar el cuadro de diálogo
        $cuadro->delete();

        // Retornar la respuesta con un mensaje indicando que el cuadro de diálogo ha sido eliminado
        return response()->json(['message' => 'Cuadro de diálogo eliminado correctamente'], 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

       
    }
}