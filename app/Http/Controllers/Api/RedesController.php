<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\redes;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedesController extends Controller
{
    public function index($user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoRead = $permisosvalidate->verificarPermiso($user, '0009', 'read');

        if ($permisoRead == '1') {
        $redes = redes::all();
        return response()->json([
            "result" => $redes
        ], Response::HTTP_OK);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}
    public function datos() {
        $redes = redes::all();
        return response()->json(
             $redes
        , Response::HTTP_OK);
    }
    public function store(Request $request, $user)
    {

        $permisosvalidate = new permisosvalidate;
        $permisoWrite = $permisosvalidate->verificarPermiso($user, '0009', 'write');

        if ($permisoWrite == '1') {
        $red = new redes();

        $red->Red = $request->Red;
        $red->Enlace = $request->Enlace;

        $red->save();

        return response()->json(['result' => $red], Response::HTTP_CREATED);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}

    public function update(Request $request, $id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoUpdate = $permisosvalidate->verificarPermiso($user, '0009', 'update');

        if ($permisoUpdate == '1') {
        $red = redes::findOrFail($id);

        $red->Red = $request->Red;
        $red->Enlace = $request->Enlace;

        $red->save();

        return response()->json(['result' => $red], Response::HTTP_OK);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}

    public function destroy($id,$user)
    {
        $permisosvalidate = new permisosvalidate;
        $permisoDelete = $permisosvalidate->verificarPermiso($user, '0009', 'delete');

        if ($permisoDelete == '1') {
            redes::destroy($id);
        return response()->json(['message' => "Deleted"], Response::HTTP_OK);
    } else {
        // El usuario no tiene permisos de escritura
        return response()->json(['error' => 'No tienes permisos para realizar esta acción'], Response::HTTP_FORBIDDEN);
    }}
}
