<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\permisos;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class permisosvalidate extends Controller
{
    public function verificarPermiso($user, $codigo, $accion) {
        // Busca el permiso del usuario
        
        $permiso = permisos::where('user', $user)
                          ->where('codigo', $codigo)
                          ->first();
    
        // Verifica si se encontró el permiso
        if ($permiso) {
            // Verifica la acción específica
            switch ($accion) {
                case 'read':
                    if($permiso->read==true){
                        return "1";
                    }
                    else{
                        return "0";
                    }
                    
                case 'write':
                    if($permiso->write==true){
                        return "1";
                    }
                    else{
                        return "0";
                    }
                case 'update':
                    if($permiso->update==true){
                        return "1";
                    }
                    else{
                        return "0";
                    }
                case 'delete':
                    if($permiso->delete==true){
                        return "1";
                    }
                    else{
                        return "0";
                    }
                default:
                    // Acción no válida
                    //return false;
                    return "3";
            }
        } else {
            // Usuario no encontrado, se podría considerar devolver false o lanzar una excepción según tus necesidades
            //return false;
            return "4";
        }
    }
    public function Permiso($user)
    {
        try {
            $permisos = permisos::where('user', $user)->get();
    
            if ($permisos->isEmpty()) {
                return response()->json([
                    "error" => "No se encontraron permisos para el usuario proporcionado.",
                ], Response::HTTP_NOT_FOUND);
            }
    
            return response()->json([
                "result" => $permisos,
            ], Response::HTTP_OK);
    
        } catch (\Exception $e) {
            return response()->json([
                "error" => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
