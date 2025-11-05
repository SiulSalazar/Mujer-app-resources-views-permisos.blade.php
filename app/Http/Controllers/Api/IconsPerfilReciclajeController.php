<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IconsPerfilReciclaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
class IconsPerfilReciclajeController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0016', 'read');
    
        if ($permisoRead == '1') {
            $icons = IconsPerfilReciclaje::all();
            return response()->json($icons, 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
        
    }
    public function datos()
    {
        $icons = IconsPerfilReciclaje::all();
        return response()->json($icons, 200);
    }

    public function store(Request $request,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0016', 'write');
    
        if ($permisoRead == '1') {
          // Aquí va la lógica para almacenar un nuevo arte reciclaje
        // Validar los datos de entrada
        $request->validate([
            'Icon' => 'required',
            'Ruta' => 'required|file', // Asegúrate de que 'Icon' sea un archivo
        ]);
    
        // Verificar si se envió un archivo correctamente
        if ($request->hasFile('Ruta') && $request->file('Ruta')->isValid()) {
            // Guardar el archivo en el almacenamiento
            $imagen = $request->file('Ruta');
            $rutaImagen = $imagen->store('Icons', 'public');
    
            // Crear un nuevo registro de icono con la ruta del archivo
            $arteReciclaje = new IconsPerfilReciclaje();
            $arteReciclaje->Ruta = $rutaImagen;
            $arteReciclaje->Icon = $request->input('Icon');
            $arteReciclaje->save();
    
            // Retornar la respuesta con el arte reciclaje creado
            return response()->json(['result' => $arteReciclaje], Response::HTTP_CREATED);
        } else {
            // Si no se envió un archivo válido, retornar un error
            return response()->json(['error' => 'El archivo no es válido'], 400);
        }
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
        
    }

    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0016', 'delete');
    
        if ($permisoRead == '1') {
            $icon = IconsPerfilReciclaje::findOrFail($id);
    
            // Obtener la ruta de la imagen asociada al registro
            $rutaImagen = $icon->Ruta;
        
            // Verificar si la ruta de la imagen está presente y es válida
            if (!empty($rutaImagen)) {
                // Eliminar la imagen del servidor si existe
                $rutaArchivo = storage_path("app/public/{$rutaImagen}");
                if (file_exists($rutaArchivo)) {
                    unlink($rutaArchivo);
                }
            }
        
            // Eliminar el registro de la base de datos
            $icon->delete();
        
            return response()->json(['message' => 'Icon deleted successfully'], 200);
     
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
           }

    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0016', 'update');
    
        if ($permisoRead == '1') {
            $request->validate([
                'Ruta' => 'required',
                'Icon' => 'required',
            ]);
    
            $icon = IconsPerfilReciclaje::findOrFail($id);
            $icon->update([
                'Ruta' => $request->file('Icon')->store('icons', 'public'),
                'Icon' => $request->Icon,
            ]);
    
            return response()->json($icon, 200);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
       
    }
}
