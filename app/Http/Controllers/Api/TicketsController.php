<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tickets;
use App\Models\Historial;
use App\Models\Estados;
use App\Models\Imagenes;
use App\Models\Modulos;
use App\Models\Funcionarios;

class TicketsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $cedula)
    {
    // Obtener valor opcional de estado
    $estadoId = $request->query('estado'); // o $request->input('estado')

    // Crear la consulta base
    $query = Tickets::where('funcionario', $cedula);

    // Si se pasó estado, agregar filtro
    if ($estadoId && $estadoId !== 'Todos') {
        $query->where('estado', $estadoId);
    }

    // Ejecutar consulta
    $tickets = $query->get();

    return response()->json([
        "result" => $tickets
    ]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $ticket = new Tickets();

        $historial = Historial::create([
            'evento' => 'creación',
            'detalle' => 'Ticket creado automáticamente'
            // created_at se guarda solo
        ]); 

        $ticket->funcionario = $request->input('funcionario_id'); // coincide con $fillable
        $ticket->descripcion = $request->input('descripcion');
        $ticket->estado = $request->input('estado');
        $ticket->modulo = $request->input('modulo');           // coincide con $fillable
        $ticket->imagenes = $request->input('imagenes', []); // array de IDs
        $ticket->historiales = [$historial->_id]; // array de IDs

        $ticket->save();

        return response()->json($ticket, Response::HTTP_CREATED);
    } 

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function datos(Request $request)
    {
        $estado = $request->query('estado', 'Todos');
        $page = $request->query('page', 1);
        $perPage = 10;

        $query = Tickets::query();

        if ($estado !== 'Todos' && $estado !== '') {
            $query->where('estado', $estado);
        }

        $tickets = $query->paginate($perPage, ['*'], 'page', $page);

        $tickets->getCollection()->transform(function ($ticket) {
            $imagenesIds = json_decode($ticket->imagenes, true) ?: [];
            $imagenes = Imagenes::whereIn('_id', $imagenesIds)->get();
            $ticket->imagenes_urls = $imagenes->map(function ($img) {
                return asset('storage/' . $img->ruta_imagen);
            })->toArray();
            return $ticket;
        });

        return response()->json($tickets, 200);
    }


    public function download($filename)
    {
        echo $filename;
    if (!Storage::disk('public')->exists($filename)) {
        abort(404, 'Archivo no encontrado');
    }

    $name = basename($filename); // para que salga con su nombre original
    return Storage::disk('public')->download($filename, $name);
    }


    //Mostrar un ticket específico
    public function show($id)
    {
        $ticket = Tickets::find($id);
        if (!$ticket) {
            return response()->json(['message' => 'Ticket no encontrado'], Response::HTTP_NOT_FOUND);
        }

        // Obtener imágenes asociadas
       /* $imagenesIds = json_decode($ticket->imagenes, true) ?: [];
        $imagenes = Imagenes::whereIn('_id', $imagenesIds)->get();
        $ticket->imagenes_urls = $imagenes->map(function($img) {
            return asset('storage/'.$img->ruta_imagen);
        });*/

        return response()->json($ticket);
    }

    public function imagenes($id)
    {
        try {
            \Log::info("Llamando a TicketsController@imagenes con ticketId: {$id}");

            $ticket = Tickets::find($id);

            if (!$ticket) {
                \Log::warning("Ticket no encontrado: {$id}");
                return response()->json([
                    'message' => 'Ticket no encontrado',
                    'imagenes' => []
                ], 404);
            }

            // Decodificar el array de imágenes
            $imagenesIds = [];
            if (is_string($ticket->imagenes)) {
                $imagenesIds = json_decode($ticket->imagenes, true) ?: [];
            } elseif (is_array($ticket->imagenes)) {
                $imagenesIds = $ticket->imagenes;
            }
            
            \Log::info("IDs de imágenes decodificados: " . json_encode($imagenesIds));
            
            if (empty($imagenesIds)) {
                \Log::info("No hay imágenes asociadas al ticket: {$id}");
                return response()->json(['imagenes' => []]);
            }

            $imagenes = Imagenes::whereIn('_id', $imagenesIds)->get();
            \Log::info("Se encontraron imágenes en BD: " . $imagenes->count());
            
            // Mostrar qué imágenes se encontraron en la BD
            foreach ($imagenes as $img) {
                \Log::info("Imagen en BD - ID: {$img->_id}, Ruta: {$img->ruta_imagen}");
            }

            $imagenesUrls = $imagenes->map(function ($img) {
                $filename = basename($img->ruta_imagen);
                \Log::info("Procesando imagen: {$filename}");
                \Log::info("Ruta original: {$img->ruta_imagen}");
                
                // Primero intentar con el nombre exacto en imagenesSoporte
                if (Storage::disk('public')->exists('imagenesSoporte/' . $filename)) {
                    \Log::info("Archivo encontrado en imagenesSoporte: {$filename}");
                    // Generar URL directa sin api/
                    return url('storage/app/public/imagenesSoporte/' . $filename);
                }
                
                // Si no se encuentra, intentar con la ruta original completa
                if (Storage::disk('public')->exists($img->ruta_imagen)) {
                    \Log::info("Archivo encontrado con ruta original: {$img->ruta_imagen}");
                    $filenameFromPath = basename($img->ruta_imagen);
                    return url('storage/app/public/imagenesSoporte/' . $filenameFromPath);
                }
                
                // También intentar en la carpeta imagenes por si acaso
                if (Storage::disk('public')->exists('imagenes/' . $filename)) {
                    \Log::info("Archivo encontrado en imagenes: {$filename}");
                    return url('storage/app/public/imagenes/' . $filename);
                }
                
                // Si no se encuentra, buscar archivos similares (mismo nombre pero diferente extensión)
                $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
                $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                foreach ($extensions as $ext) {
                    $testFilename = $nameWithoutExt . '.' . $ext;
                    if (Storage::disk('public')->exists('imagenesSoporte/' . $testFilename)) {
                        \Log::info("Archivo encontrado con extensión alternativa en imagenesSoporte: {$testFilename}");
                        return url('storage/app/public/imagenesSoporte/' . $testFilename);
                    }
                }
                
                \Log::warning("Archivo no encontrado en ningún formato: {$filename}");
                return null; // Este será filtrado
                
            })->filter(); // Filtrar valores nulos

            return response()->json([
                'imagenes' => $imagenesUrls
            ]);

        } catch (\Exception $e) {
            \Log::error("Error en TicketsController@imagenes: " . $e->getMessage());
            return response()->json([
                'message' => 'Error interno del servidor',
                'imagenes' => []
            ], 500);
        }
    }


    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @param  string  $cedula
     * @return \Illuminate\Http\Response
     */
    /*public function update(Request $request, $id)
    {
        try {
            $ticket = Tickets::find($id);
            
            if (!$ticket) {
                return response()->json(['message' => 'Ticket no encontrado'], 404);
            }

            // Crear historial de la actualización
            $historial = Historial::create([
                'evento' => 'actualización',
                'detalle' => $request->input('actualizacionDescripcion', 'Ticket actualizado')
            ]);


            if ($request->has('estadoTicket')) {
                $ticket->estado = $request->input('estadoTicket');
            }
            

            // Agregar el historial al ticket
            $historialesActuales = is_array($ticket->historiales) ? $ticket->historiales : [];
            $historialesActuales[] = $historial->_id;
            $ticket->historiales = $historialesActuales;

            $ticket->save();

            return response()->json([
                'message' => 'Ticket actualizado correctamente',
                'ticket' => $ticket
            ]);

        } catch (\Exception $e) {
            \Log::error("Error actualizando ticket: " . $e->getMessage());
            return response()->json([
                'message' => 'Error interno del servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }*/

    public function update(Request $request, $id)
    {
        try {
            $ticket = Tickets::find($id);
            if (!$ticket) {
                return response()->json(['message' => 'Ticket no encontrado'], 404);
            }

            $descripcion = $request->input('actualizacionDescripcion');
            \Log::info("Descripción de la actualización: " . $descripcion);

            // Crear historial de la actualización
            $historial = Historial::create([
                'evento' => 'actualización',
                'detalle' => $descripcion
            ]);

            // Actualizar estado si viene
            if ($request->has('estadoTicket')) {
                $ticket->estado = $request->input('estadoTicket');
            }

            // Subir nuevas imágenes si vienen
            if ($request->hasFile('imagenes')) {
                $imagenes = $request->file('imagenes');
                $imagenesIds = [];

                foreach ($imagenes as $imagen) {
                    $nombreArchivo = time() . '_' . $imagen->getClientOriginalName();
                    $imagen->storeAs('public/imagenes', $nombreArchivo);

                    // Crear registro de imagen
                    $img = Imagen::create([
                        'filename' => $nombreArchivo
                    ]);
                    $imagenesIds[] = $img->_id;
                }

                // Combinar con las imágenes existentes
                $ticket->imagenes = array_merge(
                    is_array($ticket->imagenes) ? $ticket->imagenes : [],
                    $imagenesIds
                );
            }

            // Agregar el historial al ticket
            $ticket->historiales = array_merge(
                is_array($ticket->historiales) ? $ticket->historiales : [],
                [$historial->_id]
            );

            $ticket->save();

            return response()->json([
                'message' => 'Ticket actualizado correctamente',
                'ticket' => $ticket
            ]);

        } catch (\Exception $e) {
            \Log::error("Error actualizando ticket: " . $e->getMessage());
            return response()->json([
                'message' => 'Error interno del servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
