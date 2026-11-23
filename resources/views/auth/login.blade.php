@extends('layouts.app_login')

@section('content')
<div class="login-box">
    <div class="card bw-login-card">
        <div class="card-header text-center">
            <img src="{{ asset('viewly_assets/dist/img/splashLogo.png') }}" alt="Bwagen" class="bw-login-logo">
        </div>
        <div class="card-body">
            <p class="login-box-msg">Admin Panel</p>

            <form method="POST" action="{{ route('login') }}">
            @csrf
                <div class="input-group mb-3">
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Email address" required autocomplete="email" autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="input-group mb-3">
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password" required autocomplete="current-password">
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="row align-items-center mb-4">
                    <div class="col-7">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="col-5 text-right">
                            <a class="bw-login-links" href="{{ route('password.request') }}">
                                {{ __('Forgot Password?') }}
                            </a>
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    Sign In <i class="fas fa-arrow-right ml-1"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
