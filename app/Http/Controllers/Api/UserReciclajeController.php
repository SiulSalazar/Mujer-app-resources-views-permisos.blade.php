<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\userReciclaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\codestemporals;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Mail\CorreosMailable;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\ubicacionesReciclaje;
use App\Models\SolicitudReciclaje;
class UserReciclajeController extends Controller
{
    public function storeCT(Request $request, $action)
    {
        try {
            // Validar los datos de entrada
            $CI = $request->input('CI');

            // Verificar si existe un usuario con la cédula proporcionada
            $usuario = UserReciclaje::where('CI', $CI)->first();
            if (!$usuario) {
                // Si no se encuentra un usuario con esa cédula, devolver un mensaje de error
                return response()->json(['error' => 'No se encontró un usuario con la cédula proporcionada'], Response::HTTP_NOT_FOUND);
            }

            // Eliminar el código temporal existente asociado a este número de cédula, si existe
            codestemporals::where('C_id', $CI)->delete();

            // Intentar generar un código temporal único
            $codigoTemporal = $this->generarCodigoTemporal();
            $intentos = 0;
            while (codestemporals::where('CodigoTemporal', $codigoTemporal)->exists()) {
                // Si el código generado ya existe, generamos uno nuevo hasta que sea único
                $codigoTemporal = $this->generarCodigoTemporal();
                $intentos++;

                // Evitar un bucle infinito en caso de que no se pueda generar un código temporal único
                if ($intentos > 1000) {
                    return response()->json(['error' => 'No se pudo generar un código temporal único'], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            }

            // Crear una nueva instancia de codestemporals
            $codes = new codestemporals();

            // Asignar los valores
            $codes->CodigoTemporal = $codigoTemporal;
            $codes->C_id = $CI;
            $codes->Action = $action; // Usar el valor del parámetro 'action' pasado por la URL

            // Guardar el código temporal en la base de datos
            $codes->save();

            // Obtener el correo electrónico y el nombre del usuario
            $correo = $usuario->Correo;
            $nombre = $usuario->Nombres;

            // Intentar enviar el correo electrónico con el código temporal
            try {
                Mail::to($correo)->send(new CorreosMailable($codigoTemporal, $nombre, $correo));
            } catch (\Exception $e) {
                // Eliminar el código temporal si no se pudo enviar el correo
                $codes->delete();
                return response()->json(['error' => 'No se pudo enviar el correo electrónico. Intente nuevamente.', 'reason' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            // Devolver una respuesta JSON con el código temporal generado y almacenado
            return response()->json(['DATA' => $codes], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function storeCF(Request $request)
    {
        try {
            // Validar los datos de entrada
            $request->validate([
                'CI' => 'required|string|unique:user_reciclajes,CI',
                'Correo' => 'required|email|unique:user_reciclajes,email',
                'Nombres' => 'required|string',
                'Password' => 'required|string',
                'Foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Validación de la imagen
            ]);

            // Establecer el estado como "Inactivo" si no se proporciona
            $estado = $request->input('Estado', 'Inactivo');
            $tipo = $request->input('Tipo', 'Persona Natural');
            $puntos = $request->input('Puntos', 0);

            // Encriptar la contraseña
            $password = Hash::make($request->input('Password'));

            // Crear una carpeta con el nombre del CI del usuario si no existe
            $ci = $request->input('CI');
            $carpetaCi = 'fotoreci/' . $ci;
            Storage::disk('public')->makeDirectory($carpetaCi);

            // Procesar la imagen si se proporciona
            $imagenPath = null;
            if ($request->hasFile('Foto')) {
                $imagen = $request->file('Foto');
                $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
                $imagenPath = $imagen->storeAs($carpetaCi, $nombreImagen, 'public');
            }

            // Crear el usuario con la contraseña encriptada y la ruta de la imagen
            $user = UserReciclaje::create([
                'CI' => $ci, // Cambiar a 'CI' en lugar de 'C.I'
                'Correo' => $request->input('Correo'),
                'Nombres' => $request->input('Nombres'),
                'Password' => $password,
                'Puntos' => $puntos,
                'Foto' => $imagenPath,
                'Estado' => $estado,
                'Tipo' => $tipo
            ]);

            $action = "create";
            // Llamar a la función para generar y almacenar el código temporal
            try {
                $response = $this->storeCT($request, $action);

                // Si no se envía el correo, eliminar el usuario creado y devolver el error correspondiente
                if ($response->status() !== Response::HTTP_CREATED) {
                    $errorMessage = $response->getContent();
                    $user->delete();
                    return response()->json(['error' => 'No se pudo enviar el correo electrónico. Motivo: ' . $errorMessage], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            } catch (\Exception $e) {
                // Si ocurre una excepción al enviar el correo, eliminar el usuario creado y devolver el error
                $user->delete();
                return response()->json(['error' => 'No se pudo enviar el correo electrónico. Motivo: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            // Devolver la respuesta con el mensaje y el valor de CI
            return response()->json(['CI' => $ci, 'CorreoEnviado' => true, 'Mensaje' => 'El correo electrónico se envió correctamente.'], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            // Capturar la excepción de validación y devolver los errores
            return response()->json(['error' => $e->validator->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Capturar otras excepciones y devolver un error genérico
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    public function storeall(Request $request, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0021', 'write');

        if ($permisoRead == '1') {
            try {
                // Validar los datos de entrada
                $request->validate([
                    'CI' => 'required|string|unique:user_reciclajes,CI',
                    'Correo' => 'required|email|unique:user_reciclajes,Correo',
                    'Nombres' => 'required|string',
                    'Password' => 'required|string',
                    'Tipo' => 'required|string',
                    'Foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
                ]);

                // Establecer el estado como "Inactivo" si no se proporciona
                $estado = $request->input('Estado', 'Inactivo');
                $puntos = $request->input('Puntos', 0);

                // Encriptar la contraseña
                $password = Hash::make($request->input('Password'));

                // Crear una carpeta con el nombre del CI del usuario si no existe
                $ci = $request->input('CI');
                $carpetaCi = 'fotoreci/' . $ci;
                Storage::disk('public')->makeDirectory($carpetaCi);

                // Procesar la imagen si se proporciona
                $imagenPath = null;
                if ($request->hasFile('Foto')) {
                    $imagen = $request->file('Foto');
                    $nombreImagen = time() . '_' . $imagen->getClientOriginalName();
                    $imagenPath = $imagen->storeAs($carpetaCi, $nombreImagen, 'public');
                }

                // Crear el usuario con la contraseña encriptada y la ruta de la imagen
                $user = UserReciclaje::create([
                    'CI' => $ci, // Cambiar a 'CI' en lugar de 'C.I'
                    'Correo' => $request->input('Correo'),
                    'Nombres' => $request->input('Nombres'),
                    'Password' => $password,
                    'Puntos' => $puntos,
                    'Foto' => $imagenPath,
                    'Estado' => $estado,
                    'Tipo' => $request->input('Tipo') // Utilizar el valor proporcionado para Tipo
                ]);

                $action = "create";
                // Llamar a la función para generar y almacenar el código temporal
                try {
                    $response = $this->storeCT($request, $action);

                    // Si no se envía el correo, eliminar el usuario creado y devolver el error correspondiente
                    if ($response->status() !== Response::HTTP_CREATED) {
                        $errorMessage = $response->getContent();
                        $user->delete();
                        return response()->json(['error' => 'No se pudo enviar el correo electrónico. Motivo: ' . $errorMessage], Response::HTTP_INTERNAL_SERVER_ERROR);
                    }
                } catch (\Exception $e) {
                    // Si ocurre una excepción al enviar el correo, eliminar el usuario creado y devolver el error
                    $user->delete();
                    return response()->json(['error' => 'No se pudo enviar el correo electrónico. Motivo: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
                }

                // Devolver la respuesta con el mensaje y el valor de CI
                return response()->json(['CI' => $ci, 'CorreoEnviado' => true, 'Mensaje' => 'El correo electrónico se envió correctamente.'], Response::HTTP_CREATED);
            } catch (ValidationException $e) {
                // Capturar la excepción de validación y devolver los errores
                return response()->json(['error' => $e->validator->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
            } catch (\Exception $e) {
                // Capturar otras excepciones y devolver un error genérico
                return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
    }
    public function store(Request $request)
    {
        try {
            // Validar los datos de entrada
            $request->validate([
                'CI' => 'required|string|unique:user_reciclajes,CI',
                'Correo' => 'required|email|unique:user_reciclajes,email',
                'Nombres' => 'required|string',
                'Password' => 'required|string',
                'Foto' => 'nullable|string', // Cambio en la regla de validación para aceptar una cadena de texto como la ubicación de la imagen
            ]);

            // Establecer el estado como "Inactivo" si no se proporciona
            $estado = $request->input('Estado', 'Inactivo');
            $tipo = $request->input('Tipo', 'Persona Natural');
            $puntos = $request->input('Puntos', 0);

            // Encriptar la contraseña
            $password = Hash::make($request->input('Password'));

            // Si se proporciona una ubicación de la imagen, validar y almacenar la ruta
            $imagenPath = null;
            if ($request->has('Foto')) {
                $imagenPath = $request->input('Foto');
            }

            // Crear el usuario con la contraseña encriptada y la ruta de la imagen
            $user = UserReciclaje::create([
                'CI' => $request->input('CI'),
                'Correo' => $request->input('Correo'),
                'Nombres' => $request->input('Nombres'),
                'Password' => $password,
                'Puntos' => $puntos,
                'Foto' => $imagenPath,
                'Estado' => $estado,
                'Tipo' => $tipo
            ]);

            // Llamar a la función para generar y almacenar el código temporal
            $action = "create";
            try {
                $response = $this->storeCT($request, $action);

                // Si no se envía el correo, eliminar el usuario creado y devolver el error correspondiente
                if ($response->status() !== Response::HTTP_CREATED) {
                    $errorMessage = $response->getContent();
                    $user->delete();
                    return response()->json(['error' => 'No se pudo enviar el correo electrónico. Motivo: ' . $errorMessage], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            } catch (\Exception $e) {
                // Si ocurre una excepción al enviar el correo, eliminar el usuario creado y devolver el error
                $user->delete();
                return response()->json(['error' => 'No se pudo enviar el correo electrónico. Motivo: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
            }

            // Devolver la respuesta con el mensaje, el valor de CI y el estado del correo electrónico
            return response()->json([
                'CI' => $request->input('CI'),
                'Correo' => $request->input('Correo'),
                'id' => $user->id,
                'CorreoEnviado' => true,
                'Mensaje' => 'El correo electrónico se envió correctamente.'
            ], Response::HTTP_CREATED);
        } catch (ValidationException $e) {
            // Capturar la excepción de validación y devolver los errores
            return response()->json(['error' => $e->validator->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Capturar otras excepciones y devolver un error genérico
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function index($id)
    {
        $user = UserReciclaje::find($id);

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        return response()->json($user, 200);
    }

    public function datos()
    {
        // Obtener todos los usuarios
        $users = UserReciclaje::all();

        // Verificar si hay usuarios
        if ($users->isEmpty()) {
            return response()->json(['error' => 'No se encontraron usuarios2'], 404);
        }

        // Devolver todos los usuarios y sus solicitudes como respuesta
        return response()->json(['users' => $users], 200);
    }
    public function updateCorreo(Request $request, $id)
    {
        try {
            // Buscar al usuario por su ID
            $user = UserReciclaje::find($id);

            // Verificar si el usuario existe
            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            // Obtener el CI del usuario
            $ci = $user->CI;
            $request->merge(['CI' => $ci]);
            // Actualizar el correo electrónico del usuario // Agregar el CI al cuerpo de la solicitud
            $request->validate([ // Validar que el CI esté presente en la solicitud
                'Correo' => 'required|email|unique:user_reciclajes,email'
            ]);

            $user->Correo = $request->input('Correo');
            $user->save();
            $action = "create";
            // Llamar a la función para generar y almacenar el código temporal
            $this->storeCT($request->merge(['CI' => $ci]), $action);

            return response()->json(['message' => 'Correo electrónico actualizado correctamente'], 200);
        } catch (ValidationException $e) {
            // Capturar la excepción de validación y devolver los errores
            return response()->json(['error' => $e->validator->errors()], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\Exception $e) {
            // Capturar otras excepciones y devolver un error genérico
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    // Update
    public function update(Request $request, $id)
    {
        $request->validate([
            'Correo' => 'email',
            'Nombres' => 'string',
            'Password' => 'string',
            'Puntos' => 'integer',
            'Tipo' => 'string',
            'Foto' => 'nullable|string', // Permitir tanto imagen como ruta de la imagen
            'Estado' => 'string' // Validación del estado
        ]);

        // Encriptar la nueva contraseña si se proporciona
        $password = $request->filled('Password') ? Hash::make($request->input('Password')) : null;

        $user = UserReciclaje::find($id);

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Procesar la nueva imagen o la ruta si se proporciona
        if ($request->hasFile('Foto')) {
            // Si se proporciona una imagen, guardarla y actualizar la ruta
            $imagen = $request->file('Foto');
            $imagenPath = $imagen->store('usereci', 'public');
            $user->Foto = $imagenPath;
        } elseif ($request->filled('Foto')) {
            // Si se proporciona una ruta, actualizar directamente la ruta
            $user->Foto = $request->input('Foto');
        }

        // Actualizar los campos del usuario
        $user->fill($request->all());

        // Si se proporciona una nueva contraseña, asignarla encriptada
        if ($password) {
            $user->Password = $password;
        }

        $user->save();

        return response()->json(['message' => 'Usuario actualizado correctamente'], 200);
    }

    // Destroy
    public function destroy($id, $user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0021', 'delete');

        if ($permisoRead == '1') {
            try {
                $userReciclaje = UserReciclaje::findOrFail($id);

                // Obtener el CI del usuario
                $CI = $userReciclaje->CI;

                // Eliminar la foto del usuario si existe y no está en el directorio Icons
                $fotoPath = $userReciclaje->Foto;
                if ($fotoPath && !Str::startsWith($fotoPath, 'Icons')) {
                    Storage::disk('public')->delete($fotoPath);
                }

                // Eliminar los códigos temporales asociados al usuario
                codestemporals::where('C_id', $CI)->delete();

                // Eliminar las solicitudes asociadas al usuario
                $solicitudes = SolicitudReciclaje::where('CI', $CI)->get();
                foreach ($solicitudes as $solicitud) {
                    $otraFotoPath = $solicitud->OtraFoto;
                    if ($otraFotoPath && Storage::disk('public')->exists($otraFotoPath)) {
                        Storage::disk('public')->delete($otraFotoPath);
                    }
                    $solicitud->delete();
                }

                // Eliminar las ubicaciones asociadas al usuario
                $ubicaciones = ubicacionesReciclaje::where('CI', $CI)->get();
                foreach ($ubicaciones as $ubicacion) {
                    $ubicacionFotoPath = $ubicacion->Foto;
                    if ($ubicacionFotoPath && Storage::disk('public')->exists($ubicacionFotoPath)) {
                        Storage::disk('public')->delete($ubicacionFotoPath);
                    }
                    $ubicacion->delete();
                }

                // Eliminar el usuario
                $userReciclaje->delete();

                return response()->json(['message' => 'Usuario y sus códigos temporales asociados eliminados correctamente'], 200);
            } catch (ModelNotFoundException $exception) {
                return response()->json(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
            } catch (\Exception $exception) {
                return response()->json(['error' => 'Ha ocurrido un error interno'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }
    public function destroyall($id)
    {

            try {
                $userReciclaje = UserReciclaje::findOrFail($id);

                // Obtener el CI del usuario
                $CI = $userReciclaje->CI;

                // Eliminar la foto del usuario si existe y no está en el directorio Icons
                $fotoPath = $userReciclaje->Foto;
                if ($fotoPath && !Str::startsWith($fotoPath, 'Icons')) {
                    Storage::disk('public')->delete($fotoPath);
                }

                // Eliminar los códigos temporales asociados al usuario
                codestemporals::where('C_id', $CI)->delete();

                // Eliminar las solicitudes asociadas al usuario
                $solicitudes = SolicitudReciclaje::where('CI', $CI)->get();
                foreach ($solicitudes as $solicitud) {
                    $otraFotoPath = $solicitud->OtraFoto;
                    if ($otraFotoPath && Storage::disk('public')->exists($otraFotoPath)) {
                        Storage::disk('public')->delete($otraFotoPath);
                    }
                    $solicitud->delete();
                }

                // Eliminar las ubicaciones asociadas al usuario
                $ubicaciones = ubicacionesReciclaje::where('CI', $CI)->get();
                foreach ($ubicaciones as $ubicacion) {
                    $ubicacionFotoPath = $ubicacion->Foto;
                    if ($ubicacionFotoPath && Storage::disk('public')->exists($ubicacionFotoPath)) {
                        Storage::disk('public')->delete($ubicacionFotoPath);
                    }
                    $ubicacion->delete();
                }

                // Eliminar el usuario
                $userReciclaje->delete();

                return response()->json(['message' => 'Usuario y sus recursos asociados eliminados correctamente'], 200);
            } catch (ModelNotFoundException $exception) {
                return response()->json(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
            } catch (\Exception $exception) {
                return response()->json(['error' => 'Ha ocurrido un error interno'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        
    }

    // Login
    public function login(Request $request)
    {
        // Validar las credenciales de inicio de sesión
        $credentials = $request->only('CI', 'Password');
        
        // Buscar al usuario por su CI
        $user = UserReciclaje::where('CI', $credentials['CI'])->first();

        // Verificar si el usuario existe
        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], 403);
        }

        // Encriptar la contraseña proporcionada antes de intentar la autenticación
        $password = $request->input('Password');

        // Verificar si la contraseña proporcionada es correcta
        if (!Hash::check($password, $user->Password)) {
            return response()->json(['error' => 'Contraseña errónea'], 402);
        }

        // Verificar si el usuario está activo
        if ($user->Estado !== 'Activo') {
            return response()->json(['error' => 'El usuario no está activo'], 401);
        }

        // Si todo está bien, retornar el ID del usuario
        return response()->json(['_id' => $user->_id], 200);
    }


    public function destroyCT($id)
    {
        // Buscar el código temporal por su ID
        $code = codestemporals::find($id);

        // Verificar si el código temporal existe
        if (!$code) {
            return response()->json(['error' => 'Código temporal no encontrado'], Response::HTTP_NOT_FOUND);
        }

        // Eliminar el código temporal
        $code->delete();

        // Devolver una respuesta JSON indicando que el código temporal ha sido eliminado correctamente
        return response()->json(['message' => 'Código temporal eliminado correctamente'], Response::HTTP_OK);
    }

    public function existeCodigoTemporalParaCI($codigoTemporal, $ci)
    {
        try {
            // Buscar si existe un código temporal para el CI dado
            $existeCodigoTemporal = codestemporals::where('CodigoTemporal', $codigoTemporal)
                ->where('C_id', $ci)
                ->exists();

            return $existeCodigoTemporal;
        } catch (ModelNotFoundException $exception) {
            // Manejo de errores: Código temporal no encontrado (Error 404)
            Log::error('Error 404: ' . $exception->getMessage());
            return false;
        } catch (\Exception $exception) {
            // Manejo de errores: Otro tipo de excepción (Error 500)
            Log::error('Error 500: ' . $exception->getMessage());
            return false;
        }
    }
    public function updateEstadoIfCodigoTemporalExists(Request $request, $ci)
    {
        try {
            // Verificar si existe un código temporal para el CI del usuario
            $codigoTemporal = $request->input('CodigoTemporal');
            $existeCodigoTemporal = $this->existeCodigoTemporalParaCI($codigoTemporal, $ci);

            if ($existeCodigoTemporal) {
                // Actualizar el estado del usuario a "Activo"
                $user = UserReciclaje::where('CI', $ci)->first();
                if (!$user) {
                    return response()->json(['error' => 'Usuario no encontrado'], 404);
                }

                // Guardar el estado anterior
                $estadoAnterior = $user->Estado;

                $user->Estado = 'Activo';
                $user->save();

                // Verificar si el estado se ha actualizado correctamente
                if ($user->Estado === 'Activo') {
                    // Eliminar la tabla correspondiente al código temporal
                    codestemporals::where('C_id', $ci)->delete();

                    return response()->json(['message' => 'Estado de usuario actualizado correctamente'], 200);
                } else {
                    // No se pudo actualizar el estado correctamente
                    // Revertir el estado al valor anterior
                    $user->Estado = $estadoAnterior;
                    $user->save();

                    return response()->json(['error' => 'No se pudo actualizar el estado del usuario'], 500);
                }
            } else {
                // El código temporal no existe
                return response()->json(['error' => 'Código temporal no encontrado'], 404);
            }
        } catch (\Exception $exception) {
            // Manejo de errores: Otro tipo de excepción (Error 500)
            Log::error('Error 500: ' . $exception->getMessage());
            return response()->json(['error' => 'Ha ocurrido un error interno'], 500);
        }
    }

    public function indexCT($ci)
    {
        $registro = codestemporals::where('C_id', $ci)->first();

        if (!$registro) {
            return response()->json(['error' => 'Registro no encontrado'], 404);
        }

        return response()->json(['data' => $registro], 200);
    }

    public function indexCTT()
    {
        $registro = codestemporals::all();

        return response()->json(['data' => $registro], 200);
    }
    public function indexUsers($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0021', 'read');

        if ($permisoRead == '1') {
            try {
                // Obtener todos los usuarios de reciclaje
                $usuarios = UserReciclaje::paginate(10);

                // Devolver los usuarios en formato JSON
                return response()->json(['data' => $usuarios], 200);
            } catch (\Exception $exception) {
                // Manejo de errores: Otro tipo de excepción (Error 500)
                Log::error('Error 500: ' . $exception->getMessage());
                return response()->json(['error' => 'Ha ocurrido un error interno'], 500);
            }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }
    public function resetPassword(Request $request)
    {
        try {
            // Validar los datos de entrada
            $request->validate([
                'CI' => 'required|string', // Se requiere el CI del usuario
                'Correo' => 'required|email', // Se requiere el correo electrónico del usuario
            ]);

            // Verificar si existe un usuario con el CI y correo electrónico proporcionados
            $user = UserReciclaje::where('CI', $request->input('CI'))
                ->where('Correo', $request->input('Correo'))
                ->first();

            if (!$user) {
                // El usuario no fue encontrado
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            // Eliminar cualquier código temporal existente para la misma CI
            codestemporals::where('C_id', $request->input('CI'))->delete();

            // Llamar a la función para generar y almacenar el código temporal
            $action = 'reset_password';
            $response = $this->storeCT($request, $action);

            // Obtener el código temporal generado
            $codigoTemporal = $response->getData()->DATA->CodigoTemporal;

            // Enviar el código temporal por correo electrónico
            Mail::to($user->Correo)->send(new CorreosMailable($codigoTemporal, $user->Nombres, $user->Correo));

            return response()->json(['message' => 'Se ha enviado un código temporal al correo electrónico asociado a la cuenta', 'CI' => $request->input('CI')], 200);
        } catch (\Exception $exception) {
            // Manejo de errores: Otro tipo de excepción (Error 500)
            Log::error('Error 500: ' . $exception->getMessage());
            return response()->json(['error' => 'Ha ocurrido un error interno'], 500);
        }
    }
    public function updatePasswordIfCodeExists(Request $request, $ci)
    {
        try {
            // Obtener la acción del request
            $action = $request->input('action');

            // Verificar si la acción es para resetear la contraseña
            if ($action !== 'reset_password') {
                return response()->json(['error' => 'Acción no válida para reseteo de contraseña'], 400);
            }

            // Verificar si existe un código temporal para la CI del usuario
            $codigoTemporal = $request->input('CodigoTemporal');
            $existeCodigoTemporal = codestemporals::where('CodigoTemporal', $codigoTemporal)
                ->where('C_id', $ci)
                ->exists();

            if ($existeCodigoTemporal) {
                // Actualizar la contraseña del usuario
                $user = UserReciclaje::where('CI', $ci)->first();
                if (!$user) {
                    return response()->json(['error' => 'Usuario no encontrado'], 404);
                }

                // Validar los datos de entrada
                $request->validate([
                    'Password' => 'required|string',
                ]);

                // Encriptar la nueva contraseña
                $password = Hash::make($request->input('Password'));

                // Asignar la nueva contraseña al usuario
                $user->Password = $password;
                $user->save();

                // Eliminar el código temporal asociado
                codestemporals::where('CodigoTemporal', $codigoTemporal)->delete();

                return response()->json(['message' => 'Contraseña actualizada correctamente'], 200);
            } else {
                // El código temporal no existe o no está asociado a la CI del usuario
                return response()->json(['error' => 'Código temporal no válido'], 404);
            }
        } catch (\Exception $exception) {
            // Manejo de errores: Otro tipo de excepción (Error 500)
            Log::error('Error 500: ' . $exception->getMessage());
            return response()->json(['error' => 'Ha ocurrido un error interno'], 500);
        }
    }
    function generarCodigoTemporal()
    {
        // Genera un número aleatorio hexadecimal de 6 dígitos
        $codigoTemporal = bin2hex(random_bytes(3));

        return $codigoTemporal;
    }

    public function eliminarUsuariosInactivos()
    {
        try {
            // Obtener la fecha actual
            $fechaActual = Carbon::now();

            // Obtener todos los usuarios inactivos y de tipo persona natural
            $usuariosInactivos = UserReciclaje::where('Estado', 'Inactivo')
                ->where('Tipo', 'Persona Natural')
                ->get();

            // Verificar si existen usuarios inactivos para eliminar
            if ($usuariosInactivos->isEmpty()) {
                return response()->json(['message' => 'No hay usuarios inactivos para eliminar'], 200);
            }

            // Iterar sobre cada usuario inactivo
            foreach ($usuariosInactivos as $usuario) {
                // Obtener la fecha de creación del usuario
                $fechaCreacionUsuario = Carbon::createFromFormat('Y-m-d H:i:s', $usuario->created_at);

                // Verificar si han pasado más de 12 horas desde la creación del usuario
                if ($fechaActual->diffInHours($fechaCreacionUsuario) > 12) {
                    // Eliminar los códigos temporales asociados al usuario
                    codestemporals::where('C_id', $usuario->CI)->delete();

                    // Eliminar el usuario
                    $usuario->delete();
                }
            }

            return response()->json(['message' => 'Usuarios inactivos eliminados correctamente'], 200);
        } catch (\Exception $exception) {
            // Manejo de errores: Otro tipo de excepción (Error 500)
            Log::error('Error 500: ' . $exception->getMessage());
            return response()->json(['error' => 'Ha ocurrido un error interno'], 500);
        }
    }

    public function changePasswordApp(Request $request, $userId)
    {
        try {
            // Validar los datos de entrada
            $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            // Obtener el usuario por ID
            $user = UserReciclaje::find($userId);
            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            // Verificar que la contraseña actual sea correcta
            if (!Hash::check($request->input('current_password'), $user->Password)) {
                return response()->json(['error' => 'La contraseña actual es incorrecta'], 400);
            }

            // Encriptar la nueva contraseña
            $newPassword = Hash::make($request->input('new_password'));

            // Asignar la nueva contraseña al usuario
            $user->Password = $newPassword;
            $user->save();

            return response()->json(['message' => 'Contraseña actualizada correctamente'], 200);
        } catch (\Exception $exception) {
            // Manejo de errores: Otro tipo de excepción (Error 500)
            Log::error('Error 500: ' . $exception->getMessage());
            return response()->json(['error' => 'Ha ocurrido un error interno'], 500);
        }
    }
}