<?php

use App\Mail\CorreosMailable;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Mail;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/carnet', function () {
    return view('carnet');
});
Route::get('/reporteCT', function () {
    return view('reporteCT');
});
Route::get('/reportesolicitudes', function () {
    return view('reportesolicitudes');
});
Route::get('/storage/app/public/qrcodes/{filename}', function ($filename) {
    $path = storage_path('app/public/qrcodes/' . $filename);

    if (!Storage::disk('public')->exists('qrcodes/' . $filename)) {
        abort(404);
    }

    return Response::file($path);
})->where('filename', '.*');
Route::get('/storage/app/public/fotoreci/{filename}', function ($filename) {
    $path = storage_path('app/public/fotoreci/' . $filename);

    if (!Storage::disk('public')->exists('fotoreci/' . $filename)) {
        abort(404);
    }

    return Response::file($path);
})->where('filename', '.*');
Route::get('/storage/app/public/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);

    if (!Storage::disk('public')->exists('/' . $filename)) {
        abort(404);
    }

    return Response::file($path);
})->where('filename', '.*');
Route::get('contactanos/{correo}', function($correo) {
    // Obtener el nombre del destinatario del correo electrónico
    $nombre = 'Nombre Destinatario'; // Aquí debes obtener el nombre del destinatario de alguna manera

    // Crear una instancia de CorreosMailable y pasar el correo y el nombre como argumentos
    $correoMailable = new CorreosMailable('codigo_temporal', $nombre, $correo);

    // Enviar el correo electrónico
    Mail::to($correo)->send($correoMailable);

    // Retornar una respuesta indicando que el mensaje ha sido enviado
    return "Mensaje enviado a: " . $correo;
})->name('contactanos');

Route::get('/email', function () {
    return view('emails.emailregistro');
});
Route::get('/infophp', function () {
    return view('infophp');
});
Auth::routes();



Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/mujer', function () {
    return redirect()->route('login');
});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware(['auth:sanctum'])->group(function () {
  
    
    Route::get('/procesar_formulario', function () {
        return view('procesar_formulario');
    });
    Route::get('/formsp', function () {
        return view('formulario_pizza');
    });
    Route::get('/work', function () {
        return view('work');
    });
    Route::get('/cards', function () {
        return view('cards');
    });
    Route::get('/redSocial', function () {
        return view('redessociales');
    });
    Route::get('/prime', function () {
        return view('premios');
    });
    Route::get('/rankings', function () {
        return view('RankingReci');
    });
    Route::get('/DMR', function () {
        return view('datamaterial');
    });
    Route::get('/RUR', function () {
        return view('registeruserreci');
    });
    Route::get('/recicladores', function () {
        return view('recicladores');
    });
    Route::get('/cuadrosDialogo', function () {
        return view('cuadrosDialogo');
    });
    Route::get('/lugaresreciclaje', function () {
        return view('lugaresreciclaje');
    });
    Route::get('/atencionuser', function () {
        return view('atencionuser');
    });
    Route::get('/icons', function () {
        return view('icons');
    });
    Route::get('/artesReci', function () {
        return view('artesreciclaje');
    });
    Route::get('/regis', function () {
        return view('registro');
    });
    Route::get('/', function () {
        return view('index');
    });
    Route::get('/mujer', function () {
        return view('index');
    });
    Route::get('/sletters', function () {
        return view('sopaletras');
    });
    Route::get('/rutas', function () {
        return view('rutas');
    });
    Route::get('/mimate', function () {
        return view('mimate');
    });
    Route::get('/permisos', function () {
        return view('permisos');
    });
  
    Route::get('/arti', function () {
        return view('articulos');
    });
    Route::get('/artes', function () {
        return view('artesmujer');
    });
    Route::get('/red', function () {
        return view('redes');
    });
    Route::get('/dq', function () {
        return view('dataquests');
    });
    Route::get('/tdq', function () {
        return view('typedq');
    });
    Route::get('/credi', function () {
        return view('creditos');
    });
    Route::get('/lugaresApoyo', function () {
        return view('lugaresapoyo');
    });
    Route::get('/profesionales', function () {
        return view('profesionales');
    });
    Route::get('/event', function () {
        return view('eventos');
    });
    Route::get('/buttons', function () {
        return view('buttons');
    });
    Route::get('/', function () {
        return view('home');
    });

    Route::get('/404', function () {
        return view('404');
    });
    Route::get('/blank', function () {
        return view('blank');
    });
    Route::get('/utilities-other', function () {
        return view('utilities-other');
    });
    Route::get('/charts', function () {
        return view('charts');
    });
    Route::get('/forgot-password', function () {
        return view('forgot-password');
    });
    Route::get('/estadisticos', function () {
        return view('RankingPropios');
    });
    Route::get('/tickets', function () {
        return view('Tickets');
    });
    Route::get('/ticketsUser', function () {
        return view('ticketsUser');
    });

    /*Route::get('/register', function () {
    return view('register');
});*/
    Route::get('/tables', function () {
        return view('tables');
    });
    Route::get('/utilities-animation', function () {
        return view('utilities-animation');
    });
    Route::get('/utilities-border', function () {
        return view('utilities-border');
    });
    Route::get('/utilities-color', function () {
        return view('utilities-color');
    });
});

Route::get('/12', function () {
    return view('ejem');
});
