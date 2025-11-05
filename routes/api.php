<?php

use App\Http\Controllers\Api\DataMaterialReciclajeController;
use App\Http\Controllers\Api\funcioneservices;
use App\Http\Controllers\Api\permisosuser;
use App\Http\Controllers\Api\permisosvalidate;
use App\Http\Controllers\Api\artesmujercontroller;
use App\Http\Controllers\Api\ArtesReciclajeController;
use App\Http\Controllers\Api\ArticulosController;
use App\Http\Controllers\Api\AtencionUserReciclajeController;
use App\Http\Controllers\Api\creditoscontroller;
use App\Http\Controllers\Api\DataQuestController;
use App\Http\Controllers\Api\EventosController;
use App\Http\Controllers\Api\IconsPerfilReciclajeController;
use App\Http\Controllers\Api\InfoLugaresReciclajeController;
use App\Http\Controllers\Api\LugaresApoyoController;
use App\Http\Controllers\Api\LugaresReciclajeController;
use App\Http\Controllers\Api\MimateController;
use App\Http\Controllers\Api\ProfesionalesController;
use App\Http\Controllers\Api\QuestsController;
use App\Http\Controllers\Api\RankingReciclajeController;
use App\Http\Controllers\Api\RecicladoresReciclajeController;
use App\Http\Controllers\Api\RedesController;
use App\Http\Controllers\Api\registrosController;
use App\Http\Controllers\Api\ReporteReciclajeController;
use App\Http\Controllers\Api\RutasController;
use App\Http\Controllers\Api\SolicitudReciclajeController;
use App\Http\Controllers\Api\SopaLetrasController;
use App\Http\Controllers\Api\UbicacionesReciclajeController;
use App\Http\Controllers\Api\UserReciclajeController;
use App\Http\Controllers\Api\usersystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Api\CuadrosDialogoController;
use App\Http\Controllers\Api\CallesController;
use App\Http\Controllers\Api\PremiosreciController;
use App\Http\Controllers\Api\RedesSocialesController;
use App\Http\Controllers\Api\VersionAppController;
use App\Http\Controllers\Api\FuncionariosController;
use App\Http\Controllers\Api\Moduloscontroller;
use App\Http\Controllers\Api\InterfacesController;
use App\Http\Controllers\Api\HistorialesController;
use App\Http\Controllers\Api\TicketsController;
use App\Http\Controllers\Api\ImagenesController;
use App\Http\Controllers\Api\EstadosController;
use App\Http\Controllers\Api\FirmasController;
use App\Http\Controllers\Api\ActContraseniasController;
use App\Http\Controllers\Api\MensajesController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::controller(RedesSocialesController::class)->group(function () {
    Route::get('/redessocials/{user}', 'index');
    Route::get('/redesss', 'datos');
    Route::post('/redessocial/{user}', 'store');
    Route::put('/redessocials/{id}/{user}', 'update');
    Route::delete('/redessocial/{id}/{user}', 'destroy');
});
Route::controller(VersionAppController::class)->group(function () {
    Route::get('/versiones', 'index');
    Route::get('/versiones/{app}', 'datos');
    Route::post('/version', 'store');
    Route::put('/version/{id}', 'update');
    Route::delete('/version/{id}', 'destroy');
});
Route::controller(PremiosreciController::class)->group(function () {
    Route::get('/primes/{iduser}', 'datos');
    Route::get('/prime/{user}', 'index');
    Route::post('/primel/{user}', 'store');
    Route::put('/primes/{id}/{user}', 'update');
    Route::delete('/primel/{id}/{user}', 'destroy');
    Route::get('/primescange/{idPremio}/{idUsuario}', 'canjearPuntos');

});

Route::controller(AtencionUserReciclajeController::class)->group(function () {
    Route::get('/atencion-user-reciclaje/{cedula}', 'index'); // API para obtener todos los registros de atención a usuarios de reciclaje
    Route::post('/atencion-user-reciclaje/{cedula}', 'store'); // API para crear un nuevo registro de atención a usuario de reciclaje
    Route::get('/atencion-user-reciclaje/datos', 'datos'); // API para crear un nuevo registro de atención a usuario de reciclaje
    Route::put('/atencion-user-reciclaje/{id}/{cedula}', 'update'); // API para actualizar un registro de atención a usuario de reciclaje por su ID
    Route::delete('/atencion-user-reciclaje/{id}/{cedula}', 'destroy'); // API para eliminar un registro de atención a usuario de reciclaje por su ID
});
Route::controller(CallesController::class)->group(function () {
    Route::post('/geolocal', 'getStreets'); // API para crear un nuevo registro de atención a usuario de reciclaje
    Route::post('/getZone', 'getZone');
});
Route::controller(CuadrosDialogoController::class)->group(function () {
    Route::get('/cuadros-dialogo/{cedula}', 'index'); // API para obtener todos los cuadros de diálogo
    Route::post('/cuadros-dialogo/{cedula}', 'store'); // API para crear un nuevo cuadro de diálogo
    Route::get('/cuadros-dialogo/datos', 'datos'); // API para crear un nuevo cuadro de diálogo
    Route::put('/cuadros-dialogo/{id}/{cedula}', 'update'); // API para actualizar un cuadro de diálogo por su ID
    Route::delete('/cuadros-dialogo/{id}/{cedula}', 'destroy'); // API para eliminar un cuadro de diálogo por su ID
});
Route::controller(ArtesReciclajeController::class)->group(function () {
    Route::get('/artes-reciclaje/{cedula}', 'index'); // API para obtener todos los registros
    Route::get('/artes-reciclajeRV', 'datos'); // API para obtener todos los datos de artes reciclaje
    Route::post('/artes-reciclaje/{cedula}', 'store'); // API para crear un nuevo registro
    Route::put('/artes-reciclaje/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/artes-reciclaje/{id}/{cedula}', 'destroy'); // API para eliminar un registro por su ID
    Route::get('/artes-reciclajeEF', 'eventosFuturos'); // API para obtener los eventos futuros de artes reciclaje  
});
Route::controller(DataMaterialReciclajeController::class)->group(function () {
    Route::get('/DMRCS/{cedula}', 'index'); // API para obtener todos los registros
    Route::post('/DMRC/{cedula}', 'store'); // API para crear un nuevo registro
    Route::get('/DMRC/datos', 'datos'); // API para crear un nuevo registro
    Route::put('/DMRC/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/DMRC/{id}/{cedula}', 'destroy'); // API para eliminar un registro por su ID
});
Route::controller(InfoLugaresReciclajeController::class)->group(function () {
    Route::get('/ILRC/{cedula}', 'index'); // API para obtener todos los registros
    Route::post('/ILRC/{cedula}', 'store'); // API para crear un nuevo registro
    Route::get('/ILRC/datos', 'datos'); // API para crear un nuevo registro
    Route::put('/ILRC/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/ILRC/{id}/{cedula}', 'destroy'); // API para eliminar un registro por su ID
});
Route::controller(LugaresReciclajeController::class)->group(function () {
    Route::get('/LRC/{cedula}', 'index'); // API para obtener todos los registros
    Route::get('/LRCT', 'obtenerTipos');
    Route::get('/LRCTGM/{id}', 'generateGoogleMapsUrl');
    Route::post('/LRCTP/{tipo}', 'obtenerPorTipo');
    Route::post('/LRC/{cedula}', 'store'); // API para crear un nuevo registro
    Route::get('/LRCDC', 'datos'); // API para crear un nuevo registro
    Route::put('/LRC/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/LRC/{id}/{cedula}', 'destroy'); // API para eliminar un registro por su ID
});
Route::controller(RankingReciclajeController::class)->group(function () {
    Route::get('/RRC/{cedula}', 'index'); // API para obtener todos los registros
    Route::post('/RRC/{cedula}', 'store'); // API para crear un nuevo registro
    Route::get('/RRC/datos', 'datos'); // API para crear un nuevo registro
    Route::get('/RRCpdf', 'downloadTopRankingsPdf');
    Route::put('/RRC/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/RRC/{id}/{cedula}', 'destroy'); // API para eliminar un registro por su ID
});
Route::controller(IconsPerfilReciclajeController::class)->group(function () {
    Route::get('/IPRC/{cedula}', 'index');
    Route::get('/IPRC', 'datos'); // API para obtener todos los registros
    Route::post('/IPRC/{cedula}', 'store'); // API para crear un nuevo registro
    Route::get('/IPRC/datos', 'datos'); // API para crear un nuevo registro
    Route::put('/IPRC/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/IPRC/{id}/{cedula}', 'destroy'); // API para eliminar un registro por su ID
});
Route::controller(RecicladoresReciclajeController::class)->group(function () {
    Route::get('/ReciRC/{cedula}', 'index'); // API para obtener todos los registros
    Route::post('/ReciRC/{cedula}', 'store'); // API para crear un nuevo registro
    Route::get('/ReciRC/datos/{ci}', 'datos'); // API para crear un nuevo registro
    Route::get('/ReciRC/generarPDF/{id}', 'generarPDF');
    Route::post('/ReciRCQR/{codigo}', 'generarQR');
    Route::post('/ReciRCedit/{id}/{cedula}', 'update'); // API para actualizar un registro por su ID
    Route::post('/ReciEdit/{id}', 'updateca');
    Route::delete('/ReciRC/{id}/{cedula}', 'destroy');
    Route::get('/ReciRCS', 'actualizarCodigosT'); // API para eliminar un registro por su ID
    Route::post('/ReciRCV', 'confirmarCodigoTemporal');
    Route::get('/ReciRCRT/reportes/{asociacion}', 'generarPDFRecicladores');
    Route::get('/ReciSCRT/reportes/{sector}', 'imprimirPDF');
});
Route::controller(ReporteReciclajeController::class)->group(function () {
    Route::get('/ReportRC', 'index'); // API para obtener todos los registros
    Route::post('/ReportRC/{id}', 'store'); // API para crear un nuevo registro con el id de la solicitud para borrar 
    Route::post('/ReportRCEG', 'obtenerDatosGrafico');
    Route::get('/ReportRCE', 'obtenerReporteMateriales');
    Route::post('/ReportRCEpdf', 'estructurarReporteMateriales');
    Route::post('/ReportRCGpdf', 'generarPDF');
    Route::post('/Reportpdfs', 'generarReportePDF');
    Route::post('/ReportRCGApdf', 'generarPDFAnual');
    Route::post('/ReportRCGAdta', 'estructurarReporteMaterialesAnual');
    Route::get('/ReportRC/datos', 'datos'); // API para crear un nuevo registro
    Route::put('/ReportRC/{id}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/ReportRC/{id}', 'destroy');
    Route::post('/Reportpuntos', 'calcularPuntos');
    Route::post('/ReportACpuntos/{CI}', 'actualizarPuntos');
});
Route::controller(SolicitudReciclajeController::class)->group(function () {
    Route::get('/SRC', 'index'); // API para obtener todos los registros
    Route::post('/SRC', 'store'); // API para crear un nuevo registro
    Route::post('/SRCV', 'storeV');
    Route::get('/SRC/datos/{id}', 'datos'); // API para crear un nuevo registro
    Route::put('/SRC/{id}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/SRC/{id}', 'destroy');
    Route::get('/SRCDES', 'eliminarSolicitudesAntiguas');
});
Route::controller(UbicacionesReciclajeController::class)->group(function () {
    Route::get('/URC', 'index'); // API para obtener todos los registros
    Route::post('/URCS', 'store'); // API para crear un nuevo registro
    Route::get('/URCSHOW/{id}', 'show'); // API para crear un nuevo registro
    Route::get('/URCSD', 'datos'); // API para crear un nuevo registro
    Route::put('/URC/{id}', 'update'); // API para actualizar un registro por su ID
    Route::delete('/URC/{id}', 'destroy');
});
Route::controller(UserReciclajeController::class)->group(function () {
    Route::get('/UserRC/{id}', 'index'); // Obtener un registro por su ID
    Route::post('/UserRC', 'store'); // Crear un nuevo registro
    Route::get('/UserRC/datos', 'datos'); // Crear un nuevo registro
    Route::put('/UserRC/{id}', 'update'); // Actualizar un registro por su ID
    Route::delete('/UserRC/{id}/{cedula}', 'destroy'); // Eliminar un registro por su ID
    Route::post('/UserRCL', 'login'); // Iniciar sesión
    Route::post('/UserRCT/{action}', 'storeCT'); // Crear un nuevo registro
    Route::delete('/UserRCT/{id}', 'destroyCT'); // Eliminar un registro
    Route::post('/UserRC-changePassword/{userId}', 'changePasswordApp');
    // Rutas adicionales para el control de códigos temporales
    Route::put('/UserRCUP/{ci}', 'updateEstadoIfCodigoTemporalExists'); // Actualizar estado si el código temporal existe
    Route::get('/UserRC-code/{ci}', 'indexCT'); // Obtener un registro de código temporal por su ID
    Route::get('/UserRC-codes', 'indexCTT'); // Obtener todos los registros de códigos temporales
    Route::post('/UserRC-reset-password', 'resetPassword'); // Resetear la contraseña del usuario
    Route::put('/UserRC-update-password/{ci}', 'updatePasswordIfCodeExists'); // Actualizar la contraseña del usuario si existe un código temporal asociado
    Route::put('/UserRC/{id}/update-correo', 'updateCorreo'); // Actualizar el correo electrónico de un usuario por su ID
    Route::get('/UserRCGD', 'eliminarUsuariosInactivos');
    Route::get('/UserRCall/{cedula}', 'indexUsers');
    Route::post('/UserRCal/{cedula}', 'storeall'); // Crear un nuevo registro general

});
Route::controller(artesmujercontroller::class)->group(function () {
    Route::get('/artes/{cedula}', 'index');
    Route::get('/artes2', 'datos');
    Route::post('/arte/{cedula}', 'store');
    Route::put('/arte/{id}/{cedula}', 'update');
    Route::delete('/arte/{id}/{cedula}', 'destroy');
    Route::get('/artes1', 'eventosFuturos');
});
Route::controller(registrosController::class)->group(function () {
    Route::post('/registro', 'register');
    Route::get('/registeruser', 'allusers');
    Route::delete('/deleteuser/{id}', 'delete');
    Route::put('/resetpassword/{id}', 'resetPassword');
    Route::put('/changePassword/{id}', 'changePassword');
    Route::get('/checkDefaultPassword/{id}', 'checkDefaultPassword');
});
Route::controller(ArticulosController::class)->group(function () {
    Route::get('/articulos/{cedula}', 'index');
    Route::get('/articulos1', 'datos');
    Route::post('/articulo/{cedula}', 'store');
    Route::put('/articulo/{id}/{cedula}', 'update');
    Route::delete('/articulo/{id}/{cedula}', 'destroy');
});
Route::controller(usersystem::class)->group(function () {
    Route::get('/usersystem', 'index');
});
Route::controller(permisosuser::class)->group(function () {
    Route::get('/userpermises/{cedula}', 'index');
    Route::post('/userpermis/{cedula}', 'store');
    Route::put('/userpermis/{id}/{cedula}', 'update');
    Route::delete('/userpermis/{id}/{cedula}', 'destroy');
});
Route::controller(permisosvalidate::class)->group(function () {
    Route::get('/validatepermises/{user}/{codigo}/{accion}', 'verificarPermiso');
    Route::get('/vpermises/{user}', 'Permiso');
});
Route::controller(funcioneservices::class)->group(function () {
    Route::get('/servicesfun/{cedula}', 'index');
    Route::post('/servicefun/{cedula}', 'store');
    Route::put('/servicefun/{id}/{cedula}', 'update');
    Route::delete('/servicefun/{id}/{cedula}', 'destroy');
});
Route::get('/storage/app/public/eventos/{filename}', function ($filename) {
    $path = storage_path('app/public/eventos/' . $filename);

    if (!Storage::disk('public')->exists('eventos/' . $filename)) {
        abort(404);
    }
    return Response::file($path);
})->where('filename', '.*');

Route::get('/storage/app/public/profesionales/{filename}', function ($filename) {
    $path = storage_path('app/public/profesionales/' . $filename);

    if (!Storage::disk('public')->exists('profesionales/' . $filename)) {
        abort(404);
    }


    return Response::file($path);
})->where('filename', '.*');

Route::get('/storage/app/public/artesmujer/{filename}', function ($filename) {
    $path = storage_path('app/public/artesmujer/' . $filename);

    if (!Storage::disk('public')->exists('artesmujer/' . $filename)) {
        abort(404);
    }


    return Response::file($path);
})->where('filename', '.*');

Route::get('/storage/app/public/lugares_de_apoyo/{filename}', function ($filename) {
    $path = storage_path('app/public/lugares_de_apoyo/' . $filename);

    if (!Storage::disk('public')->exists('lugares_de_apoyo/' . $filename)) {
        abort(404);
    }


    return Response::file($path);
})->where('filename', '.*');

Route::get('/storage/app/public/rutas/{filename}', function ($filename) {
    $path = storage_path('app/public/rutas/' . $filename);

    if (!Storage::disk('public')->exists('rutas/' . $filename)) {
        abort(404);
    }


    return Response::file($path);
})->where('filename', '.*');
Route::get('/storage/app/public/mimates/{filename}', function ($filename) {
    $path = storage_path('app/public/mimates/' . $filename);

    if (!Storage::disk('public')->exists('mimates/' . $filename)) {
        abort(404);
    }


    return Response::file($path);
})->where('filename', '.*');
Route::get('/storage/app/public/sopaletras/{filename}', function ($filename) {
    $path = storage_path('app/public/sopaletras/' . $filename);

    if (!Storage::disk('public')->exists('sopaletras/' . $filename)) {
        abort(404);
    }



    return Response::file($path);
})->where('filename', '.*');

Route::get('/storage/app/public/tickets/{filename}', function ($filename) {
    $path = storage_path('app/public/imagenesSoporte/' . $filename);

    if (!Storage::disk('public')->exists('imagenesSoporte/' . $filename)) {
        abort(404);
    }

    return Response::file($path);
})->where('filename', '.*')->name('tickets.imagenes');
//Ruta para descargar archivos desde el almacenamiento
Route::get('/storage/app/public/{filename}', function ($filename) {
    try {
        $path = storage_path('app/public/' . $filename);

        if (!Storage::disk('public')->exists($filename)) {
            return response()->json([
                'status'  => 'error',
                'message' => "Archivo no encontrado: {$filename}"
            ], 404);
        }

        // Descargar en lugar de visualizar
        return response()->download($path);

    } catch (\Exception $e) {
        return response()->json([
            'status'     => 'error',
            'message'    => 'Ocurrió un error en la descarga',
            'exception'  => $e->getMessage()
        ], 500);
    }
})->where('filename', '.*');

Route::get('/imagenes/{filename}', function ($filename) {
    $path = storage_path('app/public/imagenes/' . $filename);

    \Log::info("Intentando servir imagen: {$path}");

    if (!file_exists($path)) {
        \Log::warning("Archivo no encontrado: {$path}");
        abort(404, 'Imagen no encontrada');
    }

    return Response::file($path);
})->name('imagenes.ver');



Route::controller(creditoscontroller::class)->group(function () {
    Route::get('/creditos/{cedula}', 'index'); // Reemplaza 'index' con el método que deseas para listar créditos
    Route::get('/creditos1', 'datos');
    Route::post('/credito/{cedula}', 'store'); // Reemplaza 'store' con el método que deseas para guardar un nuevo crédito
    Route::put('/credito/{id}/{cedula}', 'update'); // Reemplaza 'update' con el método que deseas para actualizar un crédito
    Route::delete('/credito/{id}/{cedula}', 'destroy'); // Reemplaza 'destroy' con el método que deseas para eliminar un crédito
});
Route::controller(DataQuestController::class)->group(function () {
    Route::get('/dataquests/{cedula}', 'index');
    Route::get('/dataquestsC', 'consultaPorQuest');
    Route::get('/dataquests1', 'datos');
    Route::post('/dataquest/{cedula}', 'store');
    Route::put('/dataquest/{id}/{cedula}', 'update');
    Route::delete('/dataquest/{id}/{cedula}', 'destroy');
});

Route::controller(EventosController::class)->group(function () {
    Route::get('/eventos/{cedula}', 'index');
    Route::get('/eventos1', 'datos');
    Route::post('/evento/{cedula}', 'store');
    Route::put('/evento/{id}/{cedula}', 'update');
    Route::delete('/evento/{id}/{cedula}', 'destroy');
    Route::get('/eventos2', 'eventosFuturos');
});

Route::controller(LugaresApoyoController::class)->group(function () {
    Route::get('/lugaresapoyo/{cedula}', 'index');
    Route::get('/lugaresapoyo1', 'datos');
    Route::post('/lugarapoyo/{cedula}', 'store');
    Route::put('/lugarapoyo/{id}/{cedula}', 'update');
    Route::delete('/lugarapoyo/{id}/{cedula}', 'destroy');
});

Route::controller(MimateController::class)->group(function () {
    Route::get('/mimate/{cedula}', 'index');
    Route::get('/mimateconsult', 'consulta');
    Route::get('/mimate1', 'datos');
    Route::post('/mimate/{cedula}', 'store');
    Route::put('/mimate/{id}/{cedula}', 'update');
    Route::delete('/mimate/{id}/{cedula}', 'destroy');
});

Route::controller(ProfesionalesController::class)->group(function () {
    Route::get('/profesionales/{cedula}', 'index');
    Route::get('/profesionales1', 'datos');
    Route::post('/profesional/{cedula}', 'store');
    Route::put('/profesional/{id}/{cedula}', 'update');
    Route::delete('/profesional/{id}/{cedula}', 'destroy');
});

Route::controller(QuestsController::class)->group(function () {
    Route::get('/quests/{cedula}', 'index');
    Route::get('/quests1', 'datos');
    Route::post('/quest/{cedula}', 'store');
    Route::put('/quest/{id}/{cedula}', 'update');
    Route::delete('/quest/{id}/{cedula}', 'destroy');
});

Route::controller(RedesController::class)->group(function () {
    Route::get('/redes/{cedula}', 'index');
    Route::get('/redes1', 'datos');
    Route::post('/red/{cedula}', 'store');
    Route::put('/red/{id}/{cedula}', 'update');
    Route::delete('/red/{id}/{cedula}', 'destroy');
});

Route::controller(RutasController::class)->group(function () {
    Route::get('/rutas/{cedula}', 'index');
    Route::get('/rutas1', 'datos');
    Route::post('/ruta/{cedula}', 'store');
    Route::put('/ruta/{id}/{cedula}', 'update');
    Route::delete('/ruta/{id}/{cedula}', 'destroy');
});

Route::controller(SopaLetrasController::class)->group(function () {
    Route::get('/sopaletras/{cedula}', 'index');
    Route::get('/sopaletras1', 'datos');
    Route::post('/sopaletra/{cedula}', 'store');
    Route::put('/sopaletra/{id}/{cedula}', 'update');
    Route::delete('/sopaletra/{id}/{cedula}', 'destroy');
});

Route::controller(FuncionariosController::class)->group(function () {
    Route::get('/funcionarios', 'index');
    Route::get('/funcionarios1', 'datos');
    Route::post('/funcionario', 'create');
    Route::put('/funcionario/{id}/{cedula}', 'update');
    Route::delete('/funcionario/{id}/{cedula}', 'destroy');
});

Route::controller(InterfacesController::class)->group(function () {
    Route::get('/interfaces/{cedula}', 'index');
    Route::get('/interfaces1', 'datos');
    Route::post('/interface', 'create');
    Route::put('/interface/{id}/{cedula}', 'update');
    Route::delete('/interface/{id}/{cedula}', 'destroy');
});

Route::controller(ModulosController::class)->group(function () {
    Route::get('/modulos', 'index');
    Route::get('/modulos1', 'datos');
    Route::post('/modulo', 'create');
    Route::put('/modulo/{id}/{cedula}', 'update');
    Route::delete('/modulo/{id}/{cedula}', 'destroy');
});

Route::controller(HistorialesController::class)->group(function () {
    Route::get('/historialT/{id}', 'index');
    Route::get('/historiales1', 'datos');
    Route::get('/ticket/{ticketId}/historiales', 'porTicket');
    Route::post('/historial', 'create');
    Route::put('/historial/{id}/{cedula}', 'update');
    Route::delete('/historial/{id}/{cedula}', 'destroy');
});

Route::controller(ImagenesController::class)->group(function () {
    Route::get('/imagenes', 'index');
    Route::get('/imagenes1', 'datos');
    Route::post('/imagen', 'create');
    Route::put('/imagen/{id}/{cedula}', 'update');
    Route::delete('/imagen/{id}/{cedula}', 'destroy');
});

Route::controller(TicketsController::class)->group(function () {
    Route::get('/tickets/{cedula}', 'index');
    Route::get('/ticketsTabla', 'datos');
    Route::get('/ticket/{id}', 'show');
    Route::get('/ticketsImg/{id}', 'imagenes');
    Route::post('/ticket', 'create');
    Route::post('/ticket/{id}', 'update');
    Route::delete('/ticket/{id}/{cedula}', 'destroy');
});

Route::controller(EstadosController::class)->group(function () {
    Route::get('/estados', 'index');
    Route::get('/estados1', 'datos');
    Route::post('/estado', 'create');
    Route::put('/estado/{id}/{cedula}', 'update');
    Route::delete('/estado/{id}/{cedula}', 'destroy');
});

Route::controller(FirmasController::class)->group(function () {
    Route::get('/firmas', 'index');
    Route::get('/firmas1/{cedula}', 'datos');
    Route::post('/firma', 'create');
    Route::put('/firma/{cedula}', 'updateFirma');
    Route::delete('/firma/{id}', 'destroy');
});

Route::controller(ActContraseniasController::class)->group(function () {
    Route::post('/subirContrasenia', 'create');
    Route::get('/contrasenias1', 'datos');
    Route::get('/contrasenia/{cedula}', 'index');
});

Route::controller(MensajesController::class)->group(function () {
    Route::get('/mensajes/{ticketId}', 'notif');
    Route::get('/mensajesChat/{ticketId}', 'index');
    Route::post('/mensaje/{ticketId}', 'store');
});
