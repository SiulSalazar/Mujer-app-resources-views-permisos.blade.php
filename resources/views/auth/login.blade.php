@extends('layouts.app')

@section('content')

<div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row" >

                        <div class="col-lg-6 d-none d-lg-block " >
                            <div class="bg-register-image"></div>
                        </div>
                        <div class="col-lg-6">
                            <div style="padding: 8rem 3rem;min-height: vh; max-width: 100vh; background-position: center;">
                                <div class="text-center">
                                    <h1 class="h4 text-gray-900 mb-4">¡Bienvenido!</h1>
                                </div>
                                <!--
                                    <form method="POST" action="{{ secure_url('login') }}">
                                    @csrf 
                                    -->
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                

                                    <div class="form-group">
                                        <input type="text" id="cedula" class="form-control form-control-user @error('cedula') is-invalid @enderror" name="cedula" value="{{ old('cedula') }}" required autofocus placeholder="Número de cédula">
                                        @error('cedula')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <input type="password" id="password" class="form-control form-control-user @error('password') is-invalid @enderror" name="password" required placeholder="Contraseña">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox small">
                                            <input type="checkbox" class="custom-control-input" id="customCheck" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="customCheck">Recordarme</label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">Iniciar</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Bootstrap core JavaScript-->

@endsection