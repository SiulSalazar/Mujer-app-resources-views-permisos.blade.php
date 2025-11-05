<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\lugaresReciclaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use App\Models\InfolugaresReciclaje;

class LugaresReciclajeController extends Controller
{
    public function generateGoogleMapsUrl($id)
    {
        // Buscar el lugar de reciclaje por ID
        $lugarReciclaje = lugaresReciclaje::find($id);

        // Verificar si el lugar existe
        if (!$lugarReciclaje) {
            return response()->json(['error' => 'Lugar de reciclaje no encontrado'], 404);
        }

        // Obtener las coordenadas
        $ubicacionX = $lugarReciclaje->ubicacionx;
        $ubicacionY = $lugarReciclaje->ubicaciony;

        // Generar la URL de Google Maps
        $googleMapsUrl = "https://www.google.com/maps?q={$ubicacionX},{$ubicacionY}";

        // Retornar la URL
        return response()->json(['googleMapsUrl' => $googleMapsUrl], 200);
    }
    public function store(Request $request, $user)
{
    $permisosvalidate = new permisosvalidate;
    $permisoRead = $permisosvalidate->verificarPermiso($user, '0018', 'write');

    if ($permisoRead == '1') {

        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'tipo' => 'required|string',
            'ubicacionx' => 'required|string',
            'ubicaciony' => 'required|string',
            'nombre' => 'required|string',
            'descripcion' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg' // Validar la foto max:2048
        ]);

        // Si la validación falla, retornar los errores
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        // Crear un nuevo registro
        $nuevoRegistro = new lugaresReciclaje();
        $nuevoRegistro->tipo = $request->tipo;
        $nuevoRegistro->ubicacionx = $request->ubicacionx;
        $nuevoRegistro->ubicaciony = $request->ubicaciony;
        $nuevoRegistro->nombre = $request->nombre;
        $nuevoRegistro->descripcion = $request->descripcion;

        // Crear el campo URL basado en ubicacionx y ubicaciony
        $nuevoRegistro->url = 'https://maps.google.com/?q=' . $request->ubicacionx . ',' . $request->ubicaciony;

        // Obtener la foto del formulario
        $imagen = $request->file('foto');

        // Crear la carpeta específica para este registro
        $carpetaNombre = 'PUNTOSLIMPIOS';
        Storage::disk('public')->makeDirectory($carpetaNombre);

        // Guardar la foto en la carpeta correspondiente y obtener la ruta
        $imagenPath = $imagen->store($carpetaNombre, 'public');

        // Guardar la ruta de la foto en el nuevo registro
        $nuevoRegistro->foto = $imagenPath;

        // Guardar el nuevo registro en la base de datos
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
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0018', 'read');

        if ($permisoRead == '1') {
            $registros = lugaresReciclaje::all();
            return response()->json(['data' => $registros], 200);
        } else {
            // El usuario no tiene permisos de lectura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos()
    {
        $registros = lugaresReciclaje::all();
        return response()->json(['data' => $registros], 200);
    }

    public function update(Request $request, $id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0018', 'update');

        if ($permisoRead == '1') {
            // Buscar el registro por su ID
            $registro = lugaresReciclaje::find($id);
            if (!$registro) {
                return response()->json(['error' => 'Registro no encontrado'], 404);
            }

            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'tipo' => 'required|string',
                'ubicacionx' => 'required|string',
                'ubicaciony' => 'required|string',
                'nombre' => 'required|string',
                'descripcion' => 'required|string',
                'foto' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048' // Validar la foto solo si se proporciona
            ]);

            // Si la validación falla, retornar los errores
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 400);
            }

            // Actualizar los campos del registro
            $registro->tipo = $request->tipo;
            $registro->ubicacionx = $request->ubicacionx;
            $registro->ubicaciony = $request->ubicaciony;
            $registro->nombre = $request->nombre;
            $registro->descripcion = $request->descripcion;

            // Si se proporciona una nueva foto, manejar su almacenamiento
            if ($request->hasFile('foto')) {
                // Eliminar la foto anterior si existe
                if ($registro->foto) {
                    Storage::disk('public')->delete($registro->foto);
                }

                // Guardar la nueva foto
                $imagen = $request->file('foto');
                $carpetaNombre = 'PUNTOSLIMPIOS/' . $request->nombre;
                Storage::disk('public')->makeDirectory($carpetaNombre);
                $imagenPath = $imagen->store($carpetaNombre, 'public');
                $registro->foto = $imagenPath;
            }

            // Guardar el registro actualizado
            $registro->save();

            // Retornar la respuesta
            return response()->json(['message' => 'Registro actualizado correctamente', 'data' => $registro], 200);
        } else {
            // El usuario no tiene permisos de actualización
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0018', 'delete');

        if ($permisoRead == '1') {
            // Buscar el registro de lugar de reciclaje por su ID
            $registro = lugaresReciclaje::find($id);
            if (!$registro) {
                return response()->json(['error' => 'Registro no encontrado'], 404);
            }

            // Eliminar la foto si existe
            if ($registro->foto) {
                Storage::disk('public')->delete($registro->foto);
            }

            // Eliminar el registro de la base de datos
            $registro->delete();
            InfolugaresReciclaje::where('nombre', $registro->nombre)->delete();

            // Retornar la respuesta
            return response()->json(['message' => 'Registro y su información asociada eliminados correctamente'], 200);
        } else {
            // El usuario no tiene permisos de eliminación
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function obtenerTipos()
    {
        try {
            // Obtener todos los tipos de la base de datos
            $tipos = lugaresReciclaje::pluck('tipo')->toArray();

            // Verificar si se encontraron tipos
            if (empty($tipos)) {
                return response()->json(['error' => 'No se encontraron tipos en la base de datos'], 404);
            }

            // Obtener tipos únicos sin duplicados
            $tiposUnicos = array_unique($tipos);

            // Retornar la respuesta con los tipos únicos
            return response()->json(['tipos' => $tiposUnicos], 200);
        } catch (\Exception $e) {
            // Capturar y manejar cualquier excepción
            return response()->json(['error' => 'Error al obtener tipos: ' . $e->getMessage()], 500);
        }
    }

    public function obtenerPorTipo($tipo)
    {
        // Verificar si se proporcionó un tipo válido
        if (!$tipo) {
            return response()->json(['error' => 'Se requiere un tipo válido'], 400);
        }

        // Obtener los registros según el tipo especificado
        $registros = lugaresReciclaje::where('tipo', $tipo)->get();

        // Verificar si se encontraron registros
        if ($registros->isEmpty()) {
            return response()->json(['message' => 'No se encontraron registros para el tipo especificado'], 404);
        }

        // Retornar la respuesta con los registros encontrados
        return response()->json(['data' => $registros], 200);
    }
}