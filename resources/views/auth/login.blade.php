@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="container" style="max-width: 460px;">
    <div class="card card-sf p-4">
        <h2 class="text-accent mb-3 text-center">
            <i class="bi bi-box-arrow-in-right"></i> Iniciar sesión
        </h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label text-muted-sf">Email</label>
                <input type="email" name="email" required autofocus
                       value="{{ old('email') }}"
                       class="form-control form-control-sf @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-muted-sf">Contraseña</label>
                <input type="password" name="password" required
                       class="form-control form-control-sf @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label text-muted-sf">Recordarme</label>
            </div>

            <button type="submit" class="btn btn-accent w-100 mb-3">Entrar</button>
        </form>

        <p class="text-center text-muted-sf mb-0">
            ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a>
        </p>
    </div>
</div>
@endsection
