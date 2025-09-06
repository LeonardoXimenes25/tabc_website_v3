@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 90vh;">
    <div class="col-md-4">
        <div class="card shadow border-0">
            <div class="card-body px-4 py-4">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/cop-tabc.png') }}" alt="Logo Gereja" style="max-width: 80px;">
                    <h5 class="mt-2 fw-bold text-primary mb-0">The Alliance Bible Church</h5>
                </div>

                <div class="text-center mb-3">
                    <h4 class="fw-bold mb-0">{{ __('Login') }}</h4>
                </div>

                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.authenticate') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="login" class="form-label">{{ __('Email or Username') }}</label>
                        <input id="login" type="text"
                               class="form-control @error('login') is-invalid @enderror"
                               name="login" value="{{ old('login') }}" autocomplete="off" required autofocus>
                        @error('login')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <input id="password" type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password" autocomplete="off" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mb-2">
                        <button type="submit" class="btn btn-primary">{{ __('Login') }}</button>
                    </div>
                </form>

                <div class="d-grid mb-3">
                    <!-- Tombol Login Google -->
                    <a href="{{ route('google.redirect') }}" class="btn btn-danger">
                        {{ __('Login dengan Google') }}
                    </a>
                </div>

                <div class="mt-3 text-center">
                    <p class="mt-2">
                        {{ __("Seidauk iha account?") }}
                        <a href="{{ route('register') }}">{{ __('Registu') }}</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
