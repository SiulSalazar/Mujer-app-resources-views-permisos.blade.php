<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Funcionarios;
use App\Models\Firmas;
use App\Models\Act_contrasenias;

class FuncionariosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $funcionarios = Funcionarios::all();
        return response()->json($funcionarios, Response::HTTP_OK);
    }

    public function datos(Request $request)
    {
        $perPage = 10;

        // Obtenemos los funcionarios paginados
        $funcionarios = Funcionarios::orderBy('nombres', 'asc')->paginate($perPage);

        // Obtenemos solo cédulas únicas de esta página
        $cedulas = $funcionarios->pluck('cedula')->unique()->toArray();

        // Filtramos las firmas pendientes
        $firmasPendientes = Firmas::whereIn('funcionario_peticion', $cedulas)
            ->where('estado', 'pendiente')
            ->pluck('funcionario_peticion')
            ->toArray();

        $contraseniasPendientes = Act_contrasenias::whereIn('funcionario_id', $cedulas)
            ->where('estado', 'pendiente')
            ->pluck('funcionario_id')
            ->toArray();

        
        // Transformamos la colección paginada
        $funcionarios->getCollection()->transform(function ($func) use ($firmasPendientes, $contraseniasPendientes) {
            $func->tiene_peticion = in_array($func->cedula, $firmasPendientes, true);
            $func->tiene_contrasenia = in_array($func->cedula, $contraseniasPendientes, true);
            return $func;
        });

        return response()->json($funcionarios);
    }

    public function cedula($cedula)
    {
        $funcionario = Funcionarios::where('cedula', $cedula)->first();

        if (!$funcionario) {
            return response()->json(['error' => 'Funcionario no encontrado'], 404);
        }

        return response()->json($funcionario, Response::HTTP_OK);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'cedula'       => 'required|string',
            'nombres'      => 'required|string',
            'apellidos'    => 'required|string',
            'usuario_egob' => 'nullable|string',
        ]);

        $firma = $request->file('firma');

        $funcionario = new Funcionarios($validated);

        if ($request->hasFile('firma') && $request->file('firma')->isValid()) {
            $firma = $request->file('firma');
            $nombreArchivo = uniqid('firma_') . '.' . $firma->getClientOriginalExtension(); // asegura .p12
            $firmaPath = $firma->storeAs('firmas', $nombreArchivo, 'public');
            $funcionario->firma = $firmaPath;
        }


        $funcionario->save();

        return response()->json([
            'message' => 'Funcionario agregado correctamente',
            'data' => $funcionario
        ], Response::HTTP_CREATED);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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
    public function show($id)
    {
        //
    }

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
     * @return \Illuminate\Http\Response
     */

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
