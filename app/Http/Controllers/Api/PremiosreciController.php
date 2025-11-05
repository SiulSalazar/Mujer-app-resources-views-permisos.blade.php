<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PremiosReci;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\userReciclaje;
use App\Mail\PremioCanjeado;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
class PremiosreciController extends Controller
{
    // Listar todos los premios
    public function datos($iduser)
    {
        // Define las categorías para cada tipo de generador
        $categorias = [
            'Grandes generadores' => [
                "Grandes hoteles y resorts",
                "Grandes centros comerciales",
                "Grandes industrias manufactureras",
                "Hospitales grandes",
                "Grandes eventos públicos",
                "Grandes restaurantes y cadenas de comida rápida",
                "Grandes instituciones educativas como universidades",
                "Grandes complejos residenciales o condominios",
                "Grandes construcciones o proyectos de infraestructura",
                "Grandes eventos deportivos"
            ],
            'Medianos generadores' => [
                "Restaurantes y cafeterías de tamaño mediano",
                "Tiendas minoristas y supermercados de tamaño mediano",
                "Pequeñas industrias manufactureras",
                "Clínicas y consultorios médicos medianos",
                "Eventos sociales como bodas o fiestas privadas",
                "Escuelas y colegios",
                "Complejos residenciales de tamaño mediano",
                "Pequeñas instituciones gubernamentales o municipales",
                "Talleres mecánicos y de reparación de automóviles de tamaño mediano",
                "Eventos culturales y artísticos de tamaño mediano"
            ],
            'Pequeños generadores' => [
                "Pequeñas cafeterías y panaderías",
                "Tiendas de conveniencia y minimercados",
                "Taller de manualidades y arte",
                "Consultorios médicos y dentales pequeños",
                "Eventos familiares como cumpleaños o reuniones",
                "Pequeñas oficinas y empresas locales",
                "Hogares individuales",
                "Pequeños talleres de carpintería y herrería",
                "Salones de belleza y barberías pequeñas",
                "Eventos deportivos locales y torneos comunitarios",
                "Persona Natural"
            ],
            'Generadores especiales' => [
                "Laboratorios de investigación científica",
                "Industrias de fabricación de productos electrónicos",
                "Plantas de tratamiento de aguas residuales",
                "Empresas de limpieza y saneamiento",
                "Instalaciones de almacenamiento y eliminación de desechos tóxicos y peligrosos",
                "Laboratorios clínicos",
                "Industrias de la construcción",
                "Granjas y ranchos",
                "Plantas de energía y centrales eléctricas",
                "Aeropuertos y puertos"
            ]
        ];
    
        try {
            // Obtiene el usuario desde la base de datos
            $user = userReciclaje::find($iduser);
    
            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }
    
            // Inicializa la variable para los premios
            $premiosFiltrados = collect(); // Utiliza una colección vacía de Eloquent
    
            // Obtiene la categoría del usuario
            $categoriaUsuario = $user->Tipo;
    
            // Verifica a qué tipo de generador pertenece la categoría del usuario
            $tipoGeneradorEncontrado = false;
            foreach ($categorias as $tipoGenerador => $listaCategorias) {
                if (in_array($categoriaUsuario, $listaCategorias)) {
                    // Filtra los premios según el tipo de generador
                    $premiosFiltrados = PremiosReci::where('categoria', $tipoGenerador)->get();
                    $tipoGeneradorEncontrado = true;
                    break;
                }
            }
    
            if (!$tipoGeneradorEncontrado) {
                return response()->json(['error' => 'Categoría de usuario no válida'], 400);
            }
    
            if ($premiosFiltrados->isEmpty()) {
                return response()->json(['message' => 'No se encontraron premios para la categoría del usuario'], 200);
            }
    
            // Convertir los puntos a enteros y ordenar los premios por puntos en orden descendente
            $premiosFiltrados = $premiosFiltrados->map(function ($premio) {
                $premio->puntos = (int) $premio->puntos;
                return $premio;
            })->sortByDesc('puntos')->values();
    
            // Devolver la respuesta en formato JSON
            return response()->json($premiosFiltrados, 200);
    
        } catch (\Exception $e) {
            // Manejar cualquier excepción que ocurra
            return response()->json(['error' => 'Ocurrió un error inesperado', 'message' => $e->getMessage()], 500);
        }
    }
    

    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0024', 'read');

        if ($permisoRead == '1') {
            // Obtener todos los premios
            $premios = PremiosReci::all();
            // Devolver la respuesta en formato JSON
            return response()->json($premios);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }

    }

    // Crear un nuevo premio
    public function store(Request $request,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0024', 'write');

        if ($permisoRead == '1') {
            $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'nullable|string',
                'puntos' => 'required|integer|min:0', // Validación para asegurar números enteros no negativos
                'cant' => 'required|integer|min:0', // Validación para asegurar números enteros no negativos
                'categoria' => 'required|string|max:255',
            ]);
    
            $premio = PremiosReci::create($request->all());
            return response()->json($premio, 201);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
        
    }

    // Mostrar un premio específico
    public function show($id)
    {
        $premio = PremiosReci::find($id);

        if (!$premio) {
            return response()->json(['message' => 'Premio no encontrado'], 404);
        }

        return response()->json($premio);
    }

    // Actualizar un premio específico
    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0024', 'update');

        if ($permisoRead == '1') {
            $premio = PremiosReci::find($id);

        if (!$premio) {
            return response()->json(['message' => 'Premio no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'puntos' => 'required|integer|min:0', // Validación para asegurar números enteros no negativos
            'cant' => 'required|integer|min:0', // Validación para asegurar números enteros no negativos
            'categoria' => 'required|string|max:255',
        ]);

        $premio->update($request->all());
        return response()->json($premio);
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
        
    }

    // Eliminar un premio específico
    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0024', 'delete');

        if ($permisoRead == '1') {
            $premio = PremiosReci::find($id);

            if (!$premio) {
                return response()->json(['message' => 'Premio no encontrado'], 404);
            }
    
            $premio->delete();
            return response()->json(['message' => 'Premio eliminado correctamente']);
    
        } else {
            // El usuario no tiene permisos de escritura
            return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
        }
           }

    public function canjearPuntos($idPremio, $idUsuario)
    {
        // Buscar el premio y el usuario
        $premio = PremiosReci::find($idPremio);
        $usuario = UserReciclaje::find($idUsuario);

        if (!$premio) {
            return response()->json(['message' => 'Premio no encontrado'], 404);
        }

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Verificar si el premio tiene cantidad disponible
        if ($premio->cant <= 0) {
            return response()->json(['message' => 'Este premio ya no está disponible'], 400);
        }

        $puntosUsuario = $usuario->Puntos;

        // Verificar si el usuario tiene suficientes puntos para canjear el premio
        if ($puntosUsuario < $premio->puntos) {
            return response()->json(['message' => 'El usuario no tiene suficientes puntos para canjear este premio. Puntos actuales: ' . $puntosUsuario], 400);
        }

        // Reducir los puntos del usuario y la cantidad del premio
        $usuario->Puntos -= $premio->puntos;
        $premio->cant--;

        // Guardar los cambios en el usuario y el premio
        $usuario->save();
        $premio->save();

        // Envío de correo al usuario
        Mail::to($usuario->Correo)->send(new PremioCanjeado($usuario, $premio));

        return response()->json(['message' => 'Premio canjeado con éxito']);
    }


}