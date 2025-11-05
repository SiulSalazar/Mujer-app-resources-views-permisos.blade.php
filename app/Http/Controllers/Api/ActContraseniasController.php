<?php


namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Act_contrasenias;
use App\Models\Historial;

class ActContraseniasController extends Controller
{
    public function create(Request $request)
    {
        $act_contrasenia = new Act_contrasenias();

        $historial = Historial::create([
            'evento' => 'creación',
            'detalle' => 'Peticion de actualización de contraseña creada automáticamente'
            // created_at se guarda solo
        ]); 

        $act_contrasenia->funcionario_id = $request->input('cedulaUsuario'); // coincide con $fillable
        $act_contrasenia->contrasenia_nueva = $request->input('nuevaContrasenia');
        $act_contrasenia->estado = $request->input('estadoAct');
        $act_contrasenia->historial = [$historial->_id]; // array con el ID del historial creado

        $act_contrasenia->save();

        return response()->json([
            "result" => "Peticion de actualización de contraseña creado exitosamente",
            "act_contrasenia" => $act_contrasenia
        ], Response::HTTP_CREATED);
    }

    public function index(Request $request, $cedula)
    {
        $contrasenia = Act_contrasenias::where('funcionario_id', $cedula)
                        ->where('estado', 'pendiente')
                        ->first();

        if ($contrasenia) {
            return response()->json(['contrasenia_nueva' => $contrasenia->contrasenia_nueva], Response::HTTP_OK);
        } else {
            return response()->json(['message' => 'No hay contraseñas pendientes para este funcionario.'], Response::HTTP_NOT_FOUND);
        }
    }

    public function datos(Request $request)
    {
        $perPage = 10;

        // Obtenemos los funcionarios paginados
        $contrasenias = Act_contrasenias::orderBy('funcionario_id', 'asc')->paginate($perPage);

        // Obtenemos solo cédulas únicas de esta página
        $cedulas = $contrasenias->pluck('funcionario_id')->unique()->toArray();

        // Filtramos las contraseñas pendientes
        $contraseniasPendientes = Act_contrasenias::whereIn('funcionario_id', $cedulas)
            ->where('estado', 'pendiente')
            ->pluck('funcionario_id')
            ->toArray();

        // Transformamos la colección paginada
        $contrasenias->getCollection()->transform(function ($con) use ($contraseniasPendientes) {
            $con->tiene_contrasenia = in_array($con->funcionario_id, $contraseniasPendientes, true);
            return $con;
        });

        return response()->json($contrasenias);
    }
}
