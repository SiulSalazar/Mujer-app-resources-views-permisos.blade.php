<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataMaterialReciclaje;
use App\Models\SolicitudReciclaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Models\userReciclaje;

class SolicitudReciclajeController extends Controller
{
    // Función para mostrar todas las solicitudes
    public function index()
    {
        $solicitudes = SolicitudReciclaje::all();
        return response()->json($solicitudes, 200);
    }
    public function datos($id)
    {
        // Obtener la CI del usuario
        $usuario = UserReciclaje::findOrFail($id);


        $ciUsuario = $usuario->CI;

        // Consultar las solicitudes de reciclaje asociadas a la CI del usuario


        $solicitudes = SolicitudReciclaje::where('CI', $ciUsuario)->get();

        // Retornar las solicitudes como respuesta JSON
        return response()->json($solicitudes, 200);
    }
   public function store(Request $request)
{
    try {
        // Verificar la hora actual
        $horaActual = now()->format('H:i');
        if ($horaActual < '08:00' || $horaActual > '18:00') {
            return response()->json(['error' => 'Las solicitudes solo se pueden registrar entre las 8:00 AM y las 6:00 PM'], Response::HTTP_FORBIDDEN);
        }

        // Validar los datos de entrada
        $request->validate([
            'CI' => 'required',
            'Fecha' => 'required|date',
            'CallePrincipal' => 'required',
            'CalleSecundaria' => 'required',
            'Celular' => 'required',
            'Referencia' => 'required',
            'Foto' => 'nullable|string', // Permitir solo URL como formato de imagen
            'Sector' => 'required',
            'URL' => 'required|url',
            'Tipo_Material' => 'required',
            'Materiales' => 'required|array',
        ]);

        // Crear una nueva instancia de SolicitudReciclaje
        $modelo = new SolicitudReciclaje();

        // Llenar los atributos del modelo con los datos de la solicitud
        $modelo->CI = $request->input('CI');
        $modelo->Fecha = $request->input('Fecha');
        $modelo->CallePrincipal = $request->input('CallePrincipal');
        $modelo->CalleSecundaria = $request->input('CalleSecundaria');
        $modelo->Celular = $request->input('Celular');
        $modelo->Referencia = $request->input('Referencia');
        $modelo->Foto = $request->input('Foto'); // Guardar la URL de la imagen en el servidor
        $modelo->Sector = $request->input('Sector');
        $modelo->URL = $request->input('URL');
        $modelo->Tipo_Material = $request->input('Tipo_Material');

        // Procesar y guardar los materiales asociados al modelo
        $materiales = [];
        foreach ($request->input('Materiales') as $materialData) {
            $material = [
                'Material' => $materialData['Material'],
                'FG' => $materialData['FG'],
                'FP' => $materialData['FP']
            ];
            $materiales[] = $material;
        }
        $modelo->Materiales = $materiales;

        // Guardar el modelo en la base de datos
        $modelo->save();

        // Retornar una respuesta de éxito
        return response()->json(['message' => 'Datos guardados correctamente'], Response::HTTP_CREATED);
    } catch (\Exception $e) {
        // Manejar cualquier excepción y retornar un mensaje de error
        return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}

    
    public function storeV(Request $request)
    {
        try {
            // Verificar la hora actual
            $horaActual = now()->format('H:i');
            if ($horaActual < '08:00' || $horaActual > '18:00') {
                return response()->json(['error' => 'Las solicitudes solo se pueden registrar entre las 8:00 AM y las 6:00 PM'], Response::HTTP_FORBIDDEN);
            }
    
            // Validar los datos de entrada
            $request->validate([
                'CI' => 'required',
                'Fecha' => 'required|date',
                'CallePrincipal' => 'required',
                'CalleSecundaria' => 'required',
                'Celular' => 'required',
                'Referencia' => 'required',
                'Foto' => 'required|url', // 2MB max size for example
                'OtraFoto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Nueva validación para la URL de la otra foto
                'Sector' => 'required',
                'URL' => 'required|url',
                'Tipo_Material' => 'required',
                'Materiales' => 'required|array',
            ]);
    
            // Crear la carpeta con el nombre del CI del usuario si no existe
            $ci = $request->input('CI');
            $carpetaCi = 'fotoreci/' . $ci;
            Storage::disk('public')->makeDirectory($carpetaCi);
    
            // Procesar la imagen principal
            $imagenPath = null;
            if ($request->hasFile('Foto')) {
                $imagen = $request->file('Foto');
                $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
                $imagenPath = $imagen->storeAs($carpetaCi, $nombreImagen, 'public');
            } else {
                // Si no se proporciona una imagen, usar una imagen predeterminada
                $imagenPath = 'default.jpg'; // Cambiar 'default.jpg' por la ubicación de la imagen predeterminada
            }
    
            // Obtener la URL de la otra foto
            $otraFoto = $request->input('OtraFoto');
    
            // Crear una nueva instancia de SolicitudReciclaje
            $modelo = new SolicitudReciclaje();
    
            // Llenar los atributos del modelo con los datos de la solicitud
            $modelo->CI = $request->input('CI');
            $modelo->Fecha = $request->input('Fecha');
            $modelo->CallePrincipal = $request->input('CallePrincipal');
            $modelo->CalleSecundaria = $request->input('CalleSecundaria');
            $modelo->Celular = $request->input('Celular');
            $modelo->Referencia = $request->input('Referencia');
            $modelo->Foto = $request->input('Foto'); // Guardar la ubicación de la imagen principal en el servidor
            $modelo->OtraFoto = $imagenPath; // Guardar la URL de la otra foto
            $modelo->Sector = $request->input('Sector');
            $modelo->URL = $request->input('URL');
            $modelo->Tipo_Material = $request->input('Tipo_Material');
    
            // Procesar y guardar los materiales asociados al modelo
            $materiales = [];
            foreach ($request->input('Materiales') as $materialData) {
                $material = [
                    'Material' => $materialData['Material'],
                    'Descripcion' => $materialData['Descripcion']
                ];
                $materiales[] = $material;
            }
            $modelo->Materiales = $materiales;
    
            // Guardar el modelo en la base de datos
            $modelo->save();
    
            // Retornar una respuesta de éxito
            return response()->json(['message' => 'Datos guardados correctamente'], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            // Manejar cualquier excepción y retornar un mensaje de error
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    public function update(Request $request, $id)
    {
        // Encontrar la solicitud por su ID
        $solicitud = SolicitudReciclaje::find($id);
        if (!$solicitud) {
            return response()->json(['error' => 'Solicitud no encontrada'], 404);
        }

        // Validar los datos de entrada
        $request->validate([
            // Especifica las reglas de validación según tus necesidades
        ]);

        // Actualizar los campos de la solicitud
        $solicitud->update($request->all());

        return response()->json(['message' => 'Solicitud actualizada correctamente'], 200);
    }

    public function destroy($id)
    {
        // Encontrar la solicitud por su ID
        $solicitud = SolicitudReciclaje::find($id);
        if (!$solicitud) {
            return response()->json(['error' => 'Solicitud no encontrada'], 404);
        }

        // Obtener la ruta de la imagen 'OtraFoto'
        $fotoPath = $solicitud->OtraFoto;

        // Verificar si existe la imagen 'OtraFoto' y eliminarla del servidor si es así
        if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
            Storage::disk('public')->delete($fotoPath);
        }

        // Eliminar la solicitud
        $solicitud->delete();

        return response()->json(['message' => 'Solicitud eliminada correctamente'], 200);
    }

    public function eliminarSolicitudesAntiguas()
    {
        // Obtener la fecha actual
        $fechaActual = now();

        // Calcular la fecha límite (hace 7 días)
        $fechaLimite = $fechaActual->subDays(3);

        // Buscar las solicitudes creadas hace más de 7 días
        $solicitudesAntiguas = SolicitudReciclaje::where('created_at', '<', $fechaLimite)->get();

        // Eliminar las solicitudes antiguas utilizando la función destroy
        foreach ($solicitudesAntiguas as $solicitud) {
            $this->destroy($solicitud->id);
        }

        return response()->json(['message' => 'Solicitudes antiguas eliminadas correctamente'], 200);
    }
}