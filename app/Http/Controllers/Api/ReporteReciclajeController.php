<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReporteReciclaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SolicitudReciclaje;
use Illuminate\Support\Facades\Storage;
use App\Models\DataMaterialReciclaje;
use App\Models\userReciclaje;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteReciclajeController extends Controller
{
    public function generarReportePDF(Request $request)
    {
        $mesFiltro = $request->input('mes');

        if ($mesFiltro === 'all') {
            return $this->generarPDFAnual($request);
        } else {
            return $this->generarPDF($request);
        }
    }

    public function generarPDFAnual(Request $request)
    {
        $anoFiltro = $request->input('ano');

        // Llama a la función estructurarReporteMateriales para obtener los datos
        $data = $this->estructurarReporteMaterialesAnual($request)->getData();

        // Estructura los datos por categoría y mes
        $reporteEstructurado = [];
        foreach ($data as $item) {
            $categoria = $item->categoria;
            $mes = $item->mes;
            $cant = $item->cant;

            if (!isset($reporteEstructurado[$categoria][$mes])) {
                $reporteEstructurado[$categoria][$mes] = ['cantidad' => $cant];
            } else {
                $reporteEstructurado[$categoria][$mes]['cantidad'] += $cant;
            }
        }

        // Genera el PDF horizontal
        $pdf = PDF::loadView('pdfanual', compact('anoFiltro', 'reporteEstructurado'))->setPaper('a4', 'landscape');

        return $pdf->stream();
        //return $pdf->download('materiales_recolectados_anual.pdf');
    }
    public function estructurarReporteMaterialesAnual(Request $request)
    {
        $anoFiltro = $request->input('ano');

        // Llama a la función obtenerReporteMateriales para obtener los datos
        $data = $this->obtenerReporteMateriales()->getData();

        $reporteEstructurado = [];

        // Procesa los datos para estructurarlos según el año, mes y categoría
        foreach ($data as $item) {
            $material = $item->material;
            $cant = $item->cant;
            $mes = $item->mes;
            $ano = $item->ano;
            $categoria = $item->categoria;

            // Filtra los datos según el año proporcionado
            if ($ano == $anoFiltro) {
                if (!isset($reporteEstructurado[$categoria])) {
                    $reporteEstructurado[$categoria] = [];
                }

                if (!isset($reporteEstructurado[$categoria][$mes])) {
                    $reporteEstructurado[$categoria][$mes] = 0;
                }

                $reporteEstructurado[$categoria][$mes] += $cant;
            }
        }

        $finalResponse = [];
        foreach ($reporteEstructurado as $categoria => $meses) {
            foreach ($meses as $mes => $cant) {
                $finalResponse[] = [
                    'categoria' => $categoria,
                    'mes' => $mes,
                    'cant' => $cant,
                    'ano' => $anoFiltro,
                ];
            }
        }

        return response()->json($finalResponse);
    }
    public function generarPDF(Request $request)
    {
        $mesFiltro = $request->input('mes');
        $anoFiltro = $request->input('ano');

        // Arreglo para convertir número de mes a nombre
        $meses = [
            '01' => 'Enero',
            '02' => 'Febrero',
            '03' => 'Marzo',
            '04' => 'Abril',
            '05' => 'Mayo',
            '06' => 'Junio',
            '07' => 'Julio',
            '08' => 'Agosto',
            '09' => 'Septiembre',
            '10' => 'Octubre',
            '11' => 'Noviembre',
            '12' => 'Diciembre',
        ];

        // Verifica si el mes existe en el arreglo y lo convierte, de lo contrario deja el valor como está
        $mesFiltroNombre = isset($meses[$mesFiltro]) ? $meses[$mesFiltro] : $mesFiltro;

        // Llama a la función estructurarReporteMateriales para obtener los datos
        $data = $this->estructurarReporteMateriales($request)->getData();

        // Obtiene todos los materiales presentes en los datos
        $materiales = [];
        foreach ($data as $item) {
            if (!isset($materiales[$item->material])) {
                $materiales[$item->material] = 0;
            }
        }

        // Estructura los datos por categoría
        $reporteEstructurado = [];
        foreach ($data as $item) {
            if (!isset($reporteEstructurado[$item->categoria])) {
                $reporteEstructurado[$item->categoria] = [];
            }
            if (!isset($reporteEstructurado[$item->categoria][$item->material])) {
                $reporteEstructurado[$item->categoria][$item->material] = 0;
            }
            $reporteEstructurado[$item->categoria][$item->material] += $item->cant;
        }

        // Aquí usamos 'mesFiltroNombre' en lugar de 'mesFiltro'
        $pdf = PDF::loadView('pdfmensual', compact('mesFiltroNombre', 'anoFiltro', 'reporteEstructurado', 'materiales'));

        // Cambia a 'stream' en lugar de 'download' para mostrar el PDF en una nueva ventana
        return $pdf->stream('reporte_mensual.pdf');
    }
    public function obtenerDatosGrafico(Request $request)
    {
        // Obtener los parámetros de la solicitud
        $material = $request->input('material', 'all');
        $mes = $request->input('mes', 'all');
        $ano = $request->input('ano', 'all');
        $categoria = $request->input('categoria', 'all');

        // Obtener los datos desde obtenerReporteMateriales
        $response = $this->obtenerReporteMateriales()->getData();

        // Verificar si hay resultados antes de procesar
        if (empty($response)) {
            return response()->json([
                'message' => 'No se encontraron datos para los filtros proporcionados.'
            ], 404);
        }

        // Filtrar los datos según los parámetros proporcionados
        $filteredResponse = array_filter($response, function ($item) use ($material, $mes, $ano, $categoria) {
            $materialMatch = $material === 'all' || $item->material === $material;
            $mesMatch = $mes === 'all' || $item->mes === $mes;
            $anoMatch = $ano === 'all' || $item->ano === $ano;
            $categoriaMatch = $categoria === 'all' || $item->categoria === $categoria;

            return $materialMatch && $mesMatch && $anoMatch && $categoriaMatch;
        });

        // Verificar si hay resultados después de filtrar
        if (empty($filteredResponse)) {
            return response()->json([
                'message' => 'No se encontraron datos para los filtros proporcionados.'
            ], 404);
        }

        // Inicializar un arreglo para almacenar los totales de peso por categoría y mes
        $totalsByCategoryAndMonth = [];

        foreach ($filteredResponse as $item) {
            $categoria = $item->categoria;
            $mes = $item->mes;
            $cant = $item->cant;

            // Si no existe la entrada para esta categoría y mes, inicializarla
            if (!isset($totalsByCategoryAndMonth[$categoria][$mes])) {
                $totalsByCategoryAndMonth[$categoria][$mes] = 0;
            }

            // Sumar al total existente para esta categoría y mes
            $totalsByCategoryAndMonth[$categoria][$mes] += $cant;
        }

        // Preparar los datos en el formato necesario para los gráficos
        $labels = [];
        $data = [];

        foreach ($totalsByCategoryAndMonth as $categoria => $meses) {
            foreach ($meses as $mes => $total) {
                $labels[] = "Categoría: $categoria, Mes: $mes";
                $data[] = $total;
            }
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
    public function estructurarReporteMateriales(Request $request)
    {
        // Obtén los parámetros de mes y año de la solicitud
        $mesFiltro = $request->input('mes');
        $anoFiltro = $request->input('ano');

        // Llama a la función obtenerReporteMateriales para obtener los datos
        $data = $this->obtenerReporteMateriales()->getData();

        $reporteEstructurado = [];

        // Procesa los datos para estructurarlos según el mes, año y categoría
        foreach ($data as $item) {
            $material = $item->material;
            $cant = $item->cant;
            $mes = $item->mes;
            $ano = $item->ano;
            $categoria = $item->categoria;

            // Filtra los datos según el mes y año proporcionados
            if ($mes == $mesFiltro && $ano == $anoFiltro) {
                // Inicializa las estructuras de datos si no existen
                if (!isset($reporteEstructurado[$categoria])) {
                    $reporteEstructurado[$categoria] = [];
                }

                if (!isset($reporteEstructurado[$categoria][$material])) {
                    $reporteEstructurado[$categoria][$material] = 0;
                }

                // Suma las cantidades de material
                $reporteEstructurado[$categoria][$material] += $cant;
            }
        }

        // Formatea la respuesta final
        $finalResponse = [];

        foreach ($reporteEstructurado as $categoria => $materiales) {
            foreach ($materiales as $material => $totalCant) {
                $finalResponse[] = [
                    'material' => $material,
                    'cant' => $totalCant,
                    'mes' => $mesFiltro,
                    'ano' => $anoFiltro,
                    'categoria' => $categoria,
                ];
            }
        }

        return response()->json($finalResponse);
    }
    public function obtenerReporteMateriales()
    {
        $reports = ReporteReciclaje::all(); // Obtener todos los reportes

        $response = [];

        foreach ($reports as $report) {
            foreach ($report->datos as $dato) {
                $material = strtolower($dato['Material']); // Convertir a minúsculas

                $fg = 0;
                $fp = 0;

                if ($material == 'plastico') {
                    $fg = 42.81;
                    $fp = 15.13;
                } elseif ($material == 'carton' || $material == 'tetrapack') {
                    $fg = 2.42;
                    $fp = 0.85;
                } elseif ($material == 'vidrio') {
                    $fg = 112.78;
                    $fp = 39.86;
                } elseif ($material == 'latas') {
                    $fg = 0.07;
                    $fp = 0.03;
                } elseif ($material == 'papel') {
                    $fg = 3.99;
                    $fp = 1.41;
                }

                $cant = $dato['FG'] * $fg + $dato['FP'] * $fp;
                $mes = Carbon::parse($report['updated_at'])->format('m');
                $ano = Carbon::parse($report['updated_at'])->format('Y');
                $categoria = $report['tipo_user'];

                $item = [
                    'material' => strtoupper($material), // Convertir la primera letra a mayúsculas para la salida
                    'cant' => $cant,
                    'mes' => $mes,
                    'ano' => $ano,
                    'categoria' => $categoria,
                ];

                $response[] = $item;
            }
        }

        return response()->json($response);
    }
    public function store(Request $request, $id)
    {
        try {
            // Verificar si existe una solicitud con el ID proporcionado
            $solicitud = SolicitudReciclaje::find($id);

            if (!$solicitud) {
                return response()->json(['error' => 'No se encontró ninguna solicitud con el ID proporcionado'], Response::HTTP_NOT_FOUND);
            }

            // Validar los datos de entrada
            $validator = Validator::make($request->all(), [
                'CI' => 'required|string|max:255',
                'tipo_user' => 'required|string|max:255',
                'CR' => 'required|string|max:255', // Corregido aquí
                'datos' => 'required|array',
                'datos.*.Material' => 'required|string|max:255',
                'datos.*.FG' => 'required|integer',
                'datos.*.FP' => 'required|integer',
            ], [
                'required' => 'El campo :attribute es requerido.',
                'string' => 'El campo :attribute debe ser una cadena de caracteres.',
                'max' => 'El campo :attribute no debe exceder los 255 caracteres.',
                'array' => 'El campo :attribute debe ser un arreglo.',
                'integer' => 'El campo :attribute debe ser un número entero.',
                'datos.*.Material.required' => 'El campo Material en datos es requerido.',
                'datos.*.FG.required' => 'El campo FG en datos es requerido.',
                'datos.*.FP.required' => 'El campo FP en datos es requerido.',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], Response::HTTP_BAD_REQUEST);
            }

            // Crear una nueva instancia del reporte
            $report = new ReporteReciclaje();

            // Obtener los datos del JSON y convertirlos a un array
            $datos = [];
            foreach ($request->input('datos') as $materialData) {
                $material = [
                    'Material' => $materialData['Material'],
                    'FG' => $materialData['FG'],
                    'FP' => $materialData['FP']
                ];
                $datos[] = $material;
            }

            // Asignar los datos y otros atributos al modelo
            $report->CI = $request->input('CI');
            $report->tipo_user = $request->input('tipo_user');
            $report->CR = $request->input('CR');
            $report->datos = $datos;
            $responsePuntos = $this->calcularPuntos($request);
            $report->Puntos = $responsePuntos->getData()->puntos;
            // Guardar el reporte en la base de datos
            $report->save();

            // Calcular los puntos


            // Verificar si la operación de calcular puntos fue exitosa
            if ($responsePuntos->getStatusCode() == 200) {
                // Extraer los puntos del cuerpo de la respuesta
                $puntos = $responsePuntos->getData()->puntos;

                // Actualizar los puntos del usuario
                $responseActualizarPuntos = $this->actualizarPuntos($puntos, $report->CI);

                // Verificar si la operación de actualizar puntos fue exitosa
                if ($responseActualizarPuntos->getStatusCode() == 200) {
                    // Eliminar la solicitud
                    $responseEliminarSolicitud = $this->destroysoli($id);

                    // Verificar si la operación de eliminar la solicitud fue exitosa
                    if ($responseEliminarSolicitud->getStatusCode() == 200) {
                        // Devolver una respuesta JSON indicando que el reporte se ha creado correctamente y la solicitud se ha eliminado
                        return response()->json([
                            'message' => 'Reporte de reciclaje creado correctamente',
                            'result' => $report,
                            'puntos' => $puntos,
                            'solicitud_eliminada' => true
                        ], Response::HTTP_CREATED);
                    } else {
                        // Devolver una respuesta indicando que hubo un error al eliminar la solicitud
                        return response()->json(['error' => 'Error al eliminar la solicitud'], Response::HTTP_INTERNAL_SERVER_ERROR);
                    }
                } else {
                    // Mostrar el error específico de la función actualizarPuntos
                    $errorActualizarPuntos = json_decode($responseActualizarPuntos->getContent(), true);
                    return response()->json(['error' => 'Error al actualizar los puntos del usuario: ' . $errorActualizarPuntos['error']], Response::HTTP_INTERNAL_SERVER_ERROR);
                }
            } else {
                // Devolver una respuesta indicando que hubo un error al calcular los puntos
                return response()->json(['error' => 'Error al calcular los puntos'], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        } catch (\Exception $e) {
            // Manejar cualquier excepción y retornar un mensaje de error
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    public function destroysoli($id)
    {
        try {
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
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Capturar el error si no se encuentra la solicitud por el ID proporcionado
            return response()->json(['error' => 'Solicitud no encontrada'], 404);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar el error de consulta de la base de datos
            return response()->json(['error' => 'Error de consulta de la base de datos: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            // Capturar cualquier otra excepción y devolver un mensaje general de error
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function calcularPuntos(Request $request)
    {
        try {
            // Validar que exista la variable 'datos' en la solicitud
            $request->validate([
                'datos' => 'required|array'
            ], [
                'datos.required' => 'El campo datos es requerido.',
                'datos.array' => 'El campo datos debe ser un arreglo.'
            ]);

            // Obtener los datos del JSON y convertirlos a un array
            $datos = $request->input('datos');

            // Extraer todos los registros de DataMaterialReciclaje
            $registros = DataMaterialReciclaje::all();

            // Inicializar la variable para almacenar la suma de puntos
            $puntos = 0;

            // Iterar sobre los materiales del reporte
            foreach ($datos as $materialReporte) {
                // Buscar el material correspondiente en los registros de DataMaterialReciclaje
                $registroMaterial = $registros->firstWhere('Material', $materialReporte['Material']);

                if ($registroMaterial) {
                    // Multiplicar FG y FP del material del reporte con los de DataMaterialReciclaje
                    $puntos += $materialReporte['FG'] * $registroMaterial->PuntosFG;
                    $puntos += $materialReporte['FP'] * $registroMaterial->PuntosFP;
                }
            }

            // Devolver una respuesta JSON con la suma de puntos
            return response()->json(['message' => 'Puntos calculados correctamente', 'puntos' => $puntos], Response::HTTP_OK);
        } catch (\Exception $e) {
            // Manejar cualquier excepción y retornar un mensaje de error
            return response()->json(['error' => 'Error al procesar la solicitud: cp ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function actualizarPuntos($puntos, $CI)
    {
        try {
            // Encontrar al usuario por su CI
            $user = UserReciclaje::where('CI', $CI)->first();

            if (!$user) {
                return response()->json(['error' => 'Usuario no encontrado'], 404);
            }

            // Sumar los puntos obtenidos a los puntos actuales del usuario
            $nuevosPuntos = $user->Puntos + $puntos;

            // Actualizar los puntos del usuario con los nuevos puntos sumados
            $user->Puntos = $nuevosPuntos;
            $user->save();

            // Devolver una respuesta JSON indicando que los puntos se han actualizado correctamente
            return response()->json(['message' => 'Puntos del usuario actualizados correctamente'], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            // Si hay un error de base de datos, devolver un mensaje de error específico
            return response()->json(['error' => 'Error de base de datos: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (\Exception $e) {
            // Manejar cualquier otra excepción y retornar un mensaje de error
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    public function index()
    {
        $reportes = ReporteReciclaje::all();
        return response()->json(['result' => $reportes], Response::HTTP_OK);
    }

    public function datos()
    {
        $reportes = ReporteReciclaje::all();
        return response()->json(['result' => $reportes], Response::HTTP_OK);
    }

    // Actualizar un reporte de reciclaje existente
    public function update(Request $request, $id)
    {
        $reporte = ReporteReciclaje::find($id);
        if (!$reporte) {
            return response()->json(['error' => 'Reporte no encontrado'], Response::HTTP_NOT_FOUND);
        }

        // Actualizar los atributos del reporte
        $reporte->tipo_user = $request->input('tipo_user');
        $reporte->CR = $request->input('C.R');
        $reporte->datos = $request->input('datos');

        // Guardar los cambios en la base de datos
        $reporte->save();

        // Devolver una respuesta JSON indicando que el reporte se ha actualizado correctamente
        return response()->json(['result' => $reporte], Response::HTTP_OK);
    }

    // Eliminar un reporte de reciclaje existente
    public function destroy($id)
    {
        $reporte = ReporteReciclaje::find($id);
        if (!$reporte) {
            return response()->json(['error' => 'Reporte no encontrado'], Response::HTTP_NOT_FOUND);
        }

        // Eliminar el reporte de la base de datos
        $reporte->delete();

        // Devolver una respuesta JSON indicando que el reporte se ha eliminado correctamente
        return response()->json(['message' => 'Reporte eliminado correctamente'], Response::HTTP_OK);
    }
}
