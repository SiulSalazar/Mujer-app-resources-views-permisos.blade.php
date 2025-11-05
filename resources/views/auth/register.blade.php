@extends('layouts.app')

@section('content')

<div class="container" style="min-height: 100vh; max-width: 100vh;">

    <div style="padding: 8rem 3rem; ">
        <div class="card o-hidden border-0 shadow-lg ">

            <div class="card-body p-0">
                <!-- Fila anidada dentro del cuerpo de la tarjeta -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image" style="min-height: 70vh; max-width: 100vh;"></div>
                    <div class="col-lg-7" style="padding: 5rem 0rem; min-height: 35vh; max-width: 100vh; background-position: center;">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">¡Cree una cuenta!</h1>
                            </div>
                            <form class="user" method="POST" action="{{ secure_url('register') }}">
                                @csrf

                                <!-- Campo adicional para la contraseña manual -->
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user @error('manual_password') is-invalid @enderror" name="manual_password" id="manual_password" placeholder="Contraseña Manual" required autocomplete="manual_password">
                                    @error('manual_password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <!-- Resto del formulario -->
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-user @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" id="name" placeholder="Nombre" required autocomplete="name" autofocus>
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="text" id="cedula" class="form-control form-control-user @error('cedula') is-invalid @enderror" placeholder="Número de cédula" name="cedula" value="{{ old('cedula') }}" required>
                                    @error('cedula')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror" id="password" placeholder="Contraseña" name="password" required autocomplete="new-password">
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user" id="password-confirm" name="password_confirmation" placeholder="Repetir Contraseña" required autocomplete="new-password">
                                    </div>
                                </div>

                                <!-- Botón de registro -->
                                <button type="submit" class="btn btn-primary btn btn-primary btn-user btn-block">
                                    {{ __('Register') }}
                                </button>
                            </form>

                            <div class="text-center">
                                <a class="small" href="/forgot-password">¿Olvidaste tu contraseña?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="/login">¿Ya tienes una cuenta? ¡Inicia sesión!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
<script src="{{ secure_asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ secure_asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Complemento principal JavaScript-->
<script src="{{ secure_asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

<!-- Scripts personalizados para todas las páginas-->
<script src="{{ secure_asset('js/sb-admin-2.min.js') }}"></script>

@endsection