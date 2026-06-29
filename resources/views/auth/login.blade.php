@extends('layouts.public')

@section('title', __('Login - Station A'))

@section('content')
<section class="py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-sm-10">
                <div class="card card-premium">
                    <div class="card-header-gradient">
                        <div class="fs-1 mb-2 text-white"><img src="/images/logo-full-transparent.png" alt="Station A" title="Station A" style="filter: brightness(0) invert(1);"></div>
                        <h3 class="fw-bold mb-1 text-white">{{ __('Welcome Back') }}</h3>
                        <p class="text-white-50 mb-0">{{ __('Sign in to manage your incubation workspace.') }}</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        @if ($errors->any())<div class="alert alert-danger border-0 shadow-sm rounded-4 py-2 mb-4" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)<li><small>{{ $error }}</small></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label fw-semibold">{{ __('Email Address') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="{{ __('name@company.com') }}" value="{{ old('email') }}" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <label class="form-label fw-semibold mb-0">{{ __('Password') }}</label>
                                    <a href="#" style="color:var(--primary-color)" class="text-decoration-none"><small>{{ __('Forgot password?') }}</small></a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="••••••••" required>
                                </div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label text-muted" for="remember">{{ __('Keep me logged in') }}</label>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100 py-3 rounded-3 fw-bold mb-4">{{ __('Log In to Workspace') }}</button>

                            <div class="text-center text-muted">{{ __("Don't have an account yet?") }}<a href="{{ route('register') }}" style="color:var(--primary-color)" class="fw-semibold text-decoration-none">{{ __('Apply now') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
