<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecicladoresReciclaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\DataUriWriter;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\userReciclaje;
use App\Models\SolicitudReciclaje;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
class RecicladoresReciclajeController extends Controller
{

    public function imprimirPDF(Request $request, $sector)
    {
        // Obtener todas las solicitudes asociadas al sector proporcionado
        $solicitudes = SolicitudReciclaje::where('Sector', $sector)->get();

        // Verificar si se encontraron solicitudes asociadas al sector
        if ($solicitudes->isEmpty()) {
            return response()->json(['error' => 'No se encontraron solicitudes asociadas al sector'], Response::HTTP_NOT_FOUND);
        }

        // Iterar sobre cada solicitud para agregar el nombre del usuario
        foreach ($solicitudes as $solicitud) {
            $usuario = UserReciclaje::where('CI', $solicitud->CI)->first();
            $solicitud->nombre = $usuario ? $usuario->Nombres : 'No disponible';
        }

        // Renderizar la vista con los datos de las solicitudes
        $html = view('reportesolicitudes', compact('sector', 'solicitudes'))->render();

        // Crear una instancia de Dompdf
        $pdf = PDF::loadHTML($html);

        // Opcional: establecer configuraciones adicionales de Dompdf
        $pdf->setPaper('a4', 'landscape'); // Cambiar tamaño y orientación del papel

        // Devolver el PDF al navegador para que se muestre
        return $pdf->stream();
    }

    public function generarPDFRecicladores($asociacion)
    {
        // Obtener los recicladores de la base de datos que pertenecen a la asociación especificada
        $recicladores = RecicladoresReciclaje::where('asociacion', $asociacion)->get();

        // Verificar si se encontraron recicladores para la asociación especificada
        if ($recicladores->isEmpty()) {
            // Si no se encuentran recicladores, devolver un mensaje de error
            return response()->json(['error' => 'No se encontraron recicladores para la asociación especificada.'], Response::HTTP_NOT_FOUND);
        }

        // Renderizar la vista con los datos de los recicladores
        $html = view('reporteCT', compact('recicladores'))->render();

        // Crear una instancia de Dompdf
        $pdf = PDF::loadHTML($html);

        // Opcional: establecer configuraciones adicionales de Dompdf
        $pdf->setPaper('a4', 'portrait'); // Cambiar tamaño y orientación del papel

        // Devolver el PDF al navegador para que se muestre
        return $pdf->stream();
    }

    public function generarPDF($id)
    {
        // Obtener los datos del usuario
        $datosUsuario = RecicladoresReciclaje::findOrFail($id);

        // URLs de las imágenes
        $lgmuni = asset('storage/app/public/imagescarnet/logo muni-03.png');
        $hoj = asset('storage/app/public/imagescarnet/car-07.png');
        $lgeco = asset('storage/app/public/imagescarnet/eco-05.png');
        $userImage = asset('storage/app/public/' . $datosUsuario->foto);
        $qrImage = asset('storage/app/public/' . $datosUsuario->qr);

        // Obtener los nombres del usuario
        $nombre = $datosUsuario->nombre;
        $apellido = $datosUsuario->apellido;
        // Obtener la CI del usuario
        $ci = $datosUsuario->ci; // Asegúrate de que sea 'ci' y no 'cr'

        // Renderizar la vista del carnet con los datos del usuario a HTML
        $html = view('carnet', compact('qrImage', 'nombre', 'ci', 'apellido', 'userImage', 'lgmuni', 'hoj', 'lgeco'))->render();

        // Crear una instancia de Dompdf
        $pdf = PDF::loadHTML($html);

        // Opcional: establecer configuraciones adicionales de Dompdf
        $pdf->setPaper('a4', 'portrait'); // Cambiar tamaño y orientación del papel

        // Devolver el PDF al navegador para que se muestre
        return $pdf->stream();
    }

    public function generarCodigoT()
    {
        return str_pad(dechex(mt_rand(0, 65535)), 4, '0', STR_PAD_LEFT);
    }

    public function generarQR($codigo)
    {
        try {
            if ($codigo === null) {
                return response()->json(['error' => 'El código para generar el QR es nulo'], 500);
            }

            // Configurar el contenido y las opciones del código QR
            $contenido = $codigo;

            // Generar el código QR y obtener la representación en formato PNG
            $imagenPNG = QrCode::size(300)
                ->margin(2)
                ->encoding('UTF-8')
                ->errorCorrection('L')
                ->format('png')
                ->generate($contenido);

            // Generar un nombre único para el archivo
            $nombreArchivo = uniqid('qr_') . '.png';

            // Guardar la imagen del QR en la carpeta "public/qrcodes" utilizando el método store
            $rutaArchivo = 'qrcodes/' . $nombreArchivo;
            Storage::disk('public')->put($rutaArchivo, $imagenPNG);

            // Verificar si la imagen se guardó correctamente
            if (Storage::disk('public')->exists($rutaArchivo)) {
                // Devolver la ruta relativa del QR guardado
                return $rutaArchivo;
            } else {
                // Si la imagen no se guardó correctamente, devolver un mensaje de error
                return response()->json(['error' => 'Error al guardar la imagen del código QR'], 500);
            }
        } catch (\Exception $e) {
            // Manejar cualquier excepción y retornar un mensaje de error
            return response()->json(['error' => 'Error al generar el código QR: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0020', 'write');

        if ($permisoRead == '1') {
            // Validar los datos de entrada
            $request->validate([
                'ci' => 'required|string', // Añadir validación para el CI
                'nombre' => 'required|string',
                'apellido' => 'required|string',
                'asociacion' => 'required|string',
                'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validar la foto
            ]);

            // Obtener el CI del formulario
            $cr = $request->input('ci');
            $qr = $this->generarQR($cr);
            $codigot = $this->generarCodigoT();

            $carpetaCi = 'fotorecicladores/' . $cr;
            Storage::disk('public')->makeDirectory($carpetaCi);

            // Obtener el CI del formulario


            // Obtener la foto del formulario
            $foto = $request->file('foto');
            // Guardar la foto en la carpeta correspondiente y obtener la ruta
            $rutaFoto = $foto->store($carpetaCi, 'public');
            // Generar el código QR

            try {
                // Crear una nueva instancia del modelo y guardar los datos en la base de datos
                $dato = new RecicladoresReciclaje();
                $dato->cr = $cr;
                $dato->nombre = $request->input('nombre');
                $dato->apellido = $request->input('apellido');
                $dato->asociacion = $request->input('asociacion');
                $dato->foto = $rutaFoto; // Asignar la ruta relativa de la foto
                $dato->qr = $qr;
                $dato->codigot = $codigot; // Asignar la ruta del código QR
                $dato->save();
                // Devolver la respuesta exitosa
                return response()->json(['message' => 'Datos guardados correctamente'], Response::HTTP_CREATED);
            } catch (\Exception $e) {
                // Manejar cualquier excepción y retornar un mensaje de error
                return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function confirmarCodigoTemporal(Request $request)
    {
        try {
            // Validar los datos de entrada
            $request->validate([
                'ci' => 'required|string', // Añadir validación para el CI
                'codigo_temporal' => 'required|string' // Validar el código temporal
            ]);

            // Obtener el CI y el código temporal del formulario
            $ci = $request->input('ci');
            $codigoTemporal = $request->input('codigo_temporal');

            // Buscar el registro del reciclador por su CI en la base de datos
            $reciclador = RecicladoresReciclaje::where('cr', $ci)->first();

            // Verificar si se encontró un reciclador con el CI especificado
            if ($reciclador) {
                // Obtener el código temporal almacenado en la base de datos para el reciclador encontrado
                $codigoTemporalDB = $reciclador->codigot;

                // Verificar si el código temporal ingresado coincide con el almacenado en la base de datos
                if ($codigoTemporal === $codigoTemporalDB) {
                    // El código temporal coincide, devolver una respuesta exitosa
                    return response()->json(['message' => 'El código temporal coincide'], Response::HTTP_OK);
                } else {
                    // El código temporal no coincide, devolver un error
                    return response()->json(['error' => 'El código temporal no coincide'], Response::HTTP_BAD_REQUEST);
                }
            } else {
                // No se encontró ningún reciclador con el CI especificado, devolver un error
                return response()->json(['error' => 'No se encontró ningún reciclador con el CI especificado'], Response::HTTP_NOT_FOUND);
            }
        } catch (\Exception $e) {
            // Manejar cualquier excepción y retornar un mensaje de error
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0020', 'read');

        if ($permisoRead == '1') {
            // Si tiene permisos, obtener todos los recicladores paginados
            $recicladores = RecicladoresReciclaje::paginate(10); // Cambia 10 por la cantidad que necesites por página

            // Devolver los recicladores paginados
            return response()->json([
                "result" => $recicladores
            ], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de lectura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }

    public function datos($ci)
    {
        // Si tiene permisos, obtiene el reciclador según el número de cédula proporcionado
        $reciclador = RecicladoresReciclaje::where('cr', $ci)->first();

        if (!$reciclador) {
            return response()->json([
                "error" => "No se encontró ningún reciclador con el número de cédula proporcionado."
            ], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            "result" => $reciclador
        ], Response::HTTP_OK);
    }
    public function update(Request $request, $id, $user)
    {
        // Inicializar la variable $nuevosDatos
        $nuevosDatos = [];

        try {
            $permisosvalidate = new permisosvalidate;
            $permisoRead = $permisosvalidate->verificarPermiso($user, '0020', 'update');

            if ($permisoRead == '1') {
                // Registrar todos los datos recibidos
                Log::info("Datos recibidos: " . json_encode($request->all()));

                // Validar la solicitud
                $validatedData = $request->validate([
                    'nombre' => 'required|string',
                    'apellido' => 'required|string',
                    'asociacion' => 'required|string',
                    'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                    'codigot' => 'required|string|max:4'
                ]);

                // Encontrar el reciclador por ID
                $reciclador = RecicladoresReciclaje::findOrFail($id);

                // Guardar los nuevos datos en variables
                $nuevosDatos = [
                    'nombre' => $validatedData['nombre'],
                    'apellido' => $validatedData['apellido'],
                    'asociacion' => $validatedData['asociacion'],
                    'codigot' => $validatedData['codigot'],
                    'foto' => $request->hasFile('foto') ? $request->file('foto')->getClientOriginalName() : $reciclador->foto,
                ];

                // Registrar los nuevos datos
                Log::info("Nuevos datos: " . json_encode($nuevosDatos));

                // Actualizar los campos del reciclador
                $reciclador->nombre = $validatedData['nombre'];
                $reciclador->apellido = $validatedData['apellido'];
                $reciclador->asociacion = $validatedData['asociacion'];
                $reciclador->codigot = $validatedData['codigot'];

                // Actualizar la foto si se proporciona una nueva
                if ($request->hasFile('foto')) {
                    try {
                        // Eliminar la foto anterior si existe
                        $rutaFotoAnterior = storage_path("app/public/{$reciclador->foto}");
                        if (file_exists($rutaFotoAnterior)) {
                            unlink($rutaFotoAnterior);
                        }

                        // Guardar la nueva foto
                        $foto = $request->file('foto');
                        $carpetaCi = 'fotorecicladores/' . $reciclador->ci;
                        $rutaFotoNueva = $foto->store($carpetaCi, 'public');
                        $reciclador->foto = $rutaFotoNueva;
                    } catch (\Exception $e) {
                        Log::error("Error al actualizar la foto del reciclador: {$e->getMessage()}");
                        return response()->json(['error' => 'Error al actualizar la foto'], 500);
                    }
                }

                // Guardar los cambios en la base de datos
                $reciclador->save();

                // Devuelve la reciclador actualizada como respuesta
                return response()->json(['message' => 'Reciclador actualizado correctamente', 'result' => $reciclador], 200);
            } else {
                // El usuario no tiene permisos de escritura
                return response()->json(['error' => 'No tienes permisos para realizar esta acción'], 403);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Capturar errores de validación
            Log::error("Error de validación: {$e->getMessage()}");
            return response()->json([
                'error' => 'Error de validación',
                'details' => $e->errors(),
                'data' => $request->all(), // Agregar los datos enviados en el request
                'nuevosDatos' => $nuevosDatos // Agregar los nuevos datos del reciclador
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Capturar error si no se encuentra el modelo
            Log::error("Reciclador no encontrado: {$e->getMessage()}");
            return response()->json(['error' => 'Reciclador no encontrado'], 404);
        } catch (\Exception $e) {
            // Capturar cualquier otro error
            Log::error("Error al actualizar el reciclador: {$e->getMessage()}");
            return response()->json(['error' => 'Error al actualizar el reciclador'], 500);
        }
    }

    public function updateca(Request $request, $id)
    {
        try {
            // Filtrar los datos de entrada para eliminar campos vacíos
            $filteredData = array_filter($request->only(['nombre', 'apellido', 'asociacion', 'codigot']), function ($value) {
                return !is_null($value) && $value !== '';
            });

            // Validar los datos de entrada filtrados
            $validatedData = Validator::make($filteredData, [
                'nombre' => 'sometimes|required|string|max:255',
                'apellido' => 'sometimes|required|string|max:255',
                'asociacion' => 'sometimes|required|string|max:255',
                'codigot' => 'sometimes|required|string|max:255'
            ])->validate();

            // Asegurar que los campos no estén vacíos
            foreach ($validatedData as $key => $value) {
                if (empty(trim($value))) {
                    throw ValidationException::withMessages([$key => 'El campo no puede estar vacío']);
                }
            }

            // Buscar el reciclador por ID
            $reciclador = RecicladoresReciclaje::findOrFail($id);

            // Actualizar los datos del reciclador
            $reciclador->update($validatedData);

            // Responder con los datos actualizados y los campos ingresados
            return response()->json([
                'message' => 'Datos actualizados correctamente',
                'reciclador' => $reciclador,
                'datos_ingresados' => $validatedData
            ], 200);
        } catch (ValidationException $e) {
            // Responder con errores de validación
            return response()->json([
                'message' => 'Errores de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // Responder con cualquier otro error
            return response()->json([
                'message' => 'Error al actualizar los datos',
                'error' => $e->getMessage()
            ], 500);
        }
    }




    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0020', 'delete');

        if ($permisoRead == '1') {
            try {
                // Obtener la instancia del registro RecicladoresReciclaje por su ID
                $reciclador = RecicladoresReciclaje::findOrFail($id);

                // Verificar si se encontró el registro
                if (!$reciclador) {
                    // Si no se encuentra, devuelve un mensaje de error
                    return response()->json(['error' => "Reciclador not found"], Response::HTTP_NOT_FOUND);
                }

                // Verificar si la foto del reciclador existe antes de intentar eliminarla
                $rutaFoto = storage_path("app/public/{$reciclador->foto}");
                if (file_exists($rutaFoto)) {
                    // Eliminar la foto asociada al reciclador
                    unlink($rutaFoto);
                } else {
                    // Si la foto no se encuentra, devuelve un mensaje de error
                    return response()->json(['error' => 'Foto not found'], 404);
                }

                // Eliminar la imagen del código QR
                $rutaQR = storage_path("app/public/{$reciclador->qr}");
                if (file_exists($rutaQR)) {
                    unlink($rutaQR);
                } else {
                    return response()->json(['error' => 'QR image not found'], 404);
                }

                // Eliminar el reciclador de la base de datos
                $reciclador->delete();

                // Devuelve un mensaje de éxito
                return response()->json(['message' => 'Reciclador eliminado correctamente'], Response::HTTP_OK);
            } catch (\Exception $e) {
                // Manejar cualquier excepción y retornar un mensaje de error
                return response()->json(['error' => $e->getMessage()], 500);
            }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function actualizarCodigosT()
    {
        // Obtener todos los registros de la base de datos
        $recicladores = RecicladoresReciclaje::all();

        // Iterar sobre cada registro
        foreach ($recicladores as $reciclador) {
            // Verificar si han pasado 7 días desde la última modificación
            $fechaUltimaModificacion = Carbon::parse($reciclador->updated_at);
            $diferenciaDias = $fechaUltimaModificacion->diffInDays(Carbon::now());

            if ($diferenciaDias >= 7) {
                // Generar un nuevo código T
                $nuevoCodigoT = $this->generarCodigoT();

                // Actualizar el registro con el nuevo código T
                $reciclador->codigot = $nuevoCodigoT;
                $reciclador->save();
            }
        }

        // Devolver un mensaje indicando que se han actualizado los códigos T
        return "Se han actualizado los códigos T de forma automática";
    }
}