@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<div class="container" style="max-width: 460px;">
    <div class="card card-sf p-4">
        <h2 class="text-accent mb-3 text-center">
            <i class="bi bi-person-plus"></i> Crear cuenta
        </h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label text-muted-sf">Nombre</label>
                <input type="text" name="name" required autofocus
                       value="{{ old('name') }}"
                       class="form-control form-control-sf @error('name') is-invalid @enderror">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label text-muted-sf">Email</label>
                <input type="email" name="email" required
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

            <div class="mb-3">
                <label class="form-label text-muted-sf">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" required
                       class="form-control form-control-sf">
            </div>

            <button type="submit" class="btn btn-accent w-100 mb-3">Crear cuenta</button>
        </form>

        <p class="text-center text-muted-sf mb-0">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection
