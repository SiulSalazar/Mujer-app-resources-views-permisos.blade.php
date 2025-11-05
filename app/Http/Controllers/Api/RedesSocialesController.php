<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RedesSociales;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedesSocialesController extends Controller
{
     // Listar todas las redes sociales
     public function datos()
     {
         $redesSociales = RedesSociales::all();
         return response()->json($redesSociales, 200);
     }
     public function index($user)
     {    
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0025', 'read');

        if ($permisoRead == '1') {
            $redesSociales = RedesSociales::all();
            return response()->json($redesSociales, 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
     }
 
     // Crear una nueva red social
     public function store(Request $request,$user)
     {
         
         $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0025', 'write');

        if ($permisoRead == '1') {
            $request->validate([
                'nombre' => 'required|string|max:255',
                'RedSocial' => 'required|string|max:255',
                'url' => 'required|url',
            ]);
    
            $redSocial = RedesSociales::create([
                'nombre' => $request->nombre,
                'RedSocial' => $request->RedSocial,
                'url' => $request->url,
            ]);
    
            return response()->json($redSocial, 201);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
     }
 
     // Actualizar una red social existente
     public function update(Request $request, $id, $user)
     {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0025', 'update');

        if ($permisoRead == '1') {
            $request->validate([
                'nombre' => 'sometimes|required|string|max:255',
                'RedSocial' => 'sometimes|required|string|max:255',
                'url' => 'sometimes|required|url',
            ]);
    
            $redSocial = RedesSociales::findOrFail($id);
            $redSocial->update($request->only(['nombre', 'RedSocial', 'url']));
    
            return response()->json($redSocial, 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
     }
 
     // Eliminar una red social
     public function destroy($id,$user)
     {
        
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0025', 'delete');

        if ($permisoRead == '1') {
            $redSocial = RedesSociales::findOrFail($id);
            $redSocial->delete();
    
            return response()->json(['message' => 'Red social eliminada correctamente'], Response::HTTP_OK);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
     }
 }