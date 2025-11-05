<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ubicacionesReciclaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\userReciclaje;
class UbicacionesReciclajeController extends Controller
{
    // Función para mostrar todas las ubicaciones
    public function index()
    {
        $ubicaciones = ubicacionesReciclaje::all();
        return response()->json(['ubicaciones' => $ubicaciones], 200);
    }

    public function datos()
    {
        // Obtener todas las ubicaciones de reciclaje
        $ubicaciones = ubicacionesReciclaje::all();
    
        // Iterar sobre cada ubicación para obtener el usuario asociado a través de la relación
    
        // Devolver las ubicaciones de reciclaje con sus usuarios asociados como respuesta
        return response()->json(['ubicacioness' => $ubicaciones], 200);
    }

    // Función para almacenar una nueva ubicación
    public function store(Request $request)
    {
        $ci = $request->input('CI');
        $existingRecordsCount = ubicacionesReciclaje::where('CI', $ci)->count();
    
        if ($existingRecordsCount >= 4) {
            return response()->json(['message' => 'Has alcanzado el límite de 4 registros.'], 403);
        }
    
        $carpetaCi = 'fotoreci/' . $ci;
        Storage::disk('public')->makeDirectory($carpetaCi);
        $imagen = $request->file('Foto');
        $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
        $imagenPath = $imagen->storeAs($carpetaCi, $nombreImagen, 'public');
    
        $ubicacion = new ubicacionesReciclaje();
        $ubicacion->CI = $request->CI;
        $ubicacion->CallePrincipal = $request->CallePrincipal;
        $ubicacion->CalleSecundaria = $request->CalleSecundaria;
        $ubicacion->Referencia = $request->Referencia;
        $ubicacion->Foto = $imagenPath;
        $ubicacion->NombreUbicacion = $request->NombreUbicacion;
        $ubicacion->Sector = $request->Sector;
        $ubicacion->URL = $request->URL;
    
        $ubicacion->save();
    
        return response()->json(['message' => 'Solicitud registrada'], 201);
    }

    // Función para mostrar una ubicación específica
    public function show($id)
    {
         // Buscar el usuario por el id
         $usuario = userReciclaje::find($id);

         // Verificar si el usuario fue encontrado
         if (!$usuario) {
             return response()->json(['message' => 'Usuario no encontrado'], 404);
         }
 
         // Obtener el CI del usuario
         $CI = $usuario->CI;
        // Realizar la búsqueda por el campo CI
        $ubicaciones = ubicacionesReciclaje::where('CI', $CI)->get();

        // Verificar si se encontraron ubicaciones
        if ($ubicaciones->isEmpty()) {
            return response()->json(['message' => 'Ubicaciones no encontradas'], 404);
        }

        return response()->json( $ubicaciones, 200);
    }

    // Función para actualizar una ubicación
    public function update(Request $request, $id)
    {
        $ubicacion = ubicacionesReciclaje::find($id);
        if (!$ubicacion) {
            return response()->json(['message' => 'Ubicación no encontrada'], 404);
        }

        // Validar los datos de entrada
        $request->validate([
            'CI' => 'required',
            'CallePrincipal' => 'required',
            'CalleSecundaria' => 'required',
            'Referencia' => 'required',
            'NombreUbicacion' => 'required',
            'Sector' => 'required',
            'URL' => 'required'
        ]);

        // Actualizar los campos
        $ubicacion->CI = $request->CI;
        $ubicacion->CallePrincipal = $request->CallePrincipal;
        $ubicacion->CalleSecundaria = $request->CalleSecundaria;
        $ubicacion->Referencia = $request->Referencia;
        $ubicacion->NombreUbicacion = $request->NombreUbicacion;
        $ubicacion->Sector = $request->Sector;
        $ubicacion->URL = $request->URL;

        // Si se proporciona una nueva imagen, actualizarla
        if ($request->hasFile('Foto')) {
            // Eliminar la imagen anterior
            Storage::disk('public')->delete($ubicacion->Foto);
            // Almacenar la nueva imagen
            $imagenPath = $request->file('Foto')->store('ubicaciones', 'public');
            $ubicacion->Foto = $imagenPath;
        }

        $ubicacion->save();

        return response()->json(['ubicacion' => $ubicacion], 200);
    }

    // Función para eliminar una ubicación
    public function destroy($id)
    {
        $ubicacion = ubicacionesReciclaje::findOrFail($id);

        // Elimina el archivo de almacenamiento
        $rutaArchivo = storage_path("app/public/{$ubicacion->Foto}");
        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        } else {
            return response()->json(['message' => 'Ubicación no encontrada'], 404);
        }

        // Elimina el evento de la base de datos
        $ubicacion->delete();

        return response()->json(['message' => 'Ubicación eliminada correctamente'], 200);
    }
}
