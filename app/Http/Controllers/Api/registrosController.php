<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class registrosController extends Controller
{
    public function register(Request $request)
    {
        try {
            // Validación
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'cedula' => 'required|string|size:10|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);
    
            // Crear usuario
            $user = new User();
            $user->name = $validatedData['name'];
            $user->cedula = $validatedData['cedula'];
            $user->password = Hash::make($validatedData['password']);
    
            $user->save();
    
            return response()->json(['result' => $user], Response::HTTP_CREATED);
        } catch (\Exception $e) {
            // Manejar errores de validación
            return response()->json(['error' => $e->getMessage()], Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }
    public function allusers()
    {
        $users = User::all();

        return response()->json(
            $users,
            Response::HTTP_OK
        );
    }
    public function delete(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente'], Response::HTTP_OK);
    }

    public function resetPassword(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $user->password = Hash::make('password');
        $user->save();

        return response()->json(['message' => 'Contraseña reiniciada correctamente'], Response::HTTP_OK);
    }

    public function changePassword(Request $request, $id)
    {
        // Validar la solicitud
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Obtener el usuario actual
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
        }

        // Verificar si la contraseña actual es correcta
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['error' => 'La contraseña actual no es válida'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Actualizar la contraseña del usuario con la nueva contraseña proporcionada
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Contraseña cambiada correctamente'], Response::HTTP_OK);
    }
    public function checkDefaultPassword($id)
    {
        // Encuentra el usuario por su ID
        $user = User::find($id);
    
        // Verifica si el usuario existe
        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado.'], Response::HTTP_NOT_FOUND);
        }
    
        // Extrae la contraseña almacenada del usuario
        $hashedPassword = $user->password;
    
        // Compara la contraseña extraída con la cadena "password"
        $isDefaultPassword = Hash::check('password', $hashedPassword);
    
        // Devuelve el resultado en la respuesta JSON
        return response()->json(['isDefaultPassword' => $isDefaultPassword]);
    }
}
