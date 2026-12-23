@extends('layouts.master')

@section('title', 'Login')

@section('layout')
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden">
                        <div class="bg-primary-subtle">
                            <div class="row">
                                <div class="col-7">
                                    <div class="text-primary p-4">
                                        <h5 class="text-primary">Welcome Back!</h5>
                                        <p>Sign in to continue to {{ $appName ?? config('app.name') }}.</p>
                                    </div>
                                </div>
                                <div class="col-5 align-self-end">
                                    <img src="{{ theme('images/profile-img.png') }}" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="auth-logo">
                                <a href="{{ url('/') }}" class="auth-logo-light">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <span class="avatar-title rounded-circle bg-light">
                                            <img src="{{ app_logo('light') }}" alt="" class="rounded-circle" height="34">
                                        </span>
                                    </div>
                                </a>
                                <a href="{{ url('/') }}" class="auth-logo-dark">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <span class="avatar-title rounded-circle bg-light">
                                            <img src="{{ app_logo('dark') }}" alt="" class="rounded-circle" height="34">
                                        </span>
                                    </div>
                                </a>
                            </div>
                            <div class="p-2">
                                <x-alert />

                                <form class="form-horizontal" method="POST" action="{{ route('login.store') }}" novalidate>
                                    @csrf

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                            id="email" placeholder="Enter email" value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password">Password</label>
                                        <div class="input-group auth-pass-inputgroup">
                                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                                id="password" placeholder="Enter password" required>
                                            <button class="btn btn-light" type="button" id="password-addon">
                                                <i class="mdi mdi-eye-outline"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember-check" value="1">
                                        <label class="form-check-label" for="remember-check">Remember me</label>
                                    </div>

                                    <div class="mt-3 d-grid">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">Log In</button>
                                    </div>

                                    </form>

                                    @if (($demoAccounts ?? collect())->isNotEmpty())
                                        <div class="mt-4">
                                            <div class="d-flex align-items-center mb-3">
                                                <hr class="flex-grow-1 my-0">
                                                <span class="px-2 text-muted font-size-12 text-uppercase">Uji coba tanpa daftar</span>
                                                <hr class="flex-grow-1 my-0">
                                            </div>
                                            <div class="d-grid gap-2">
                                                @foreach ($demoAccounts as $demo)
                                                    <form method="POST" action="{{ route('login.demo', $demo['key']) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-light w-100 text-start d-flex align-items-center gap-3 py-2">
                                                            <span class="avatar-xs flex-shrink-0">
                                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary font-size-16">
                                                                    <i class="bx {{ $demo['icon'] }}"></i>
                                                                </span>
                                                            </span>
                                                            <span class="flex-grow-1">
                                                                <span class="d-block fw-semibold">Masuk sebagai {{ $demo['label'] }}</span>
                                                                <span class="d-block text-muted font-size-12">{{ $demo['description'] }}</span>
                                                            </span>
                                                            <i class="bx bx-right-arrow-alt font-size-18 text-muted"></i>
                                                        </button>
                                                    </form>
                                                @endforeach
                                            </div>
                                            <p class="text-muted font-size-12 mt-2 mb-0 text-center">Akun demo berisi data contoh dan dapat direset sewaktu-waktu.</p>
                                        </div>
                                    @endif

                                    <div class="mt-4 text-center">
                                        <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-medium text-primary">Daftarkan klinik Anda</a></p>
                                    </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 text-center">
                        <p>© {{ now()->year }} {{ $appName ?? config('app.name') }}. Crafted with
                            <i class="mdi mdi-heart text-danger"></i> </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
