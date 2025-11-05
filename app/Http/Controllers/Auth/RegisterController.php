<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // Agregada esta línea
use Symfony\Component\HttpFoundation\Response;


class RegisterController extends Controller
{
    use RegistersUsers;

    protected $UserirectTo = RouteServiceProvider::HOME;

    // Agrega la constante estática con el código permitido
    const ALLOWED_CODE = '1325GADM'; // Reemplaza 'tu_codigo_especifico' con el código que desees

    public function showRegistrationForm()
    {
        $users = User::all();
        return view('auth.register', compact('users'));
    }

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'cedula' => [
                'required',
                'string',
                'size:10', // Verifica que la cédula tenga exactamente 10 caracteres
                Rule::unique('users', 'cedula'), // Asegura que la cédula sea única en la tabla 'users'
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed']
        ]);
    }

    protected function create(array $data)
    {
        // Crea el usuario si el código es correcto
        return User::create([
            'name' => $data['name'],
            'cedula' => $data['cedula'],
            'password' => Hash::make($data['password']),
        ]);
    }

   
}
