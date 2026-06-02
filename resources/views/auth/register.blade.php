@extends('layouts.public')

@section('title', __('Application - Station A'))

@section('content')
<section class="py-5 my-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-9 col-sm-11">
                <div class="card card-premium">
                    <div class="card-header-gradient">
                        <div class="fs-1 mb-2 text-white"><img src="/images/logo-full-transparent.png" alt="Station A" title="Station A" style="filter: brightness(0) invert(1);"></div>
                        <h3 class="fw-bold mb-1 text-white">{{ __('Startup Incubator Application') }}</h3>
                        <p class="text-white-50 mb-0">{{ __('Create your candidate profile to begin your incubation journey.') }}</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        @if ($errors->any())<div class="alert alert-danger border-0 shadow-sm rounded-4 py-2 mb-4" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)<li><small>{{ $error }}</small></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label fw-semibold">{{ __('Founder Full Name') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-user text-muted"></i></span>
                                    <input type="text" name="name" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="{{ __('Jane Doe') }}" value="{{ old('name') }}" required autofocus>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">{{ __('Work Email Address') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="{{ __('jane@mycompany.com') }}" value="{{ old('email') }}" required>
                                </div>
                                <div class="form-text text-muted">{{ __('We will use this address to send feedback and candidature decisions.') }}</div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label fw-semibold">{{ __('Password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-lock text-muted"></i></span>
                                        <input type="password" name="password" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="••••••••" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-check-double text-muted"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="••••••••" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label text-muted" for="terms"><small>{{ __('I agree to the incubator privacy guidelines and selection criteria.') }}</small></label>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100 py-3 rounded-3 fw-bold mb-4">{{ __('Submit Application & Register') }}</button>

                            <div class="text-center text-muted">{{ __('Already registered?') }}<a href="{{ route('login') }}" style="color:var(--primary-color)" class="fw-semibold text-decoration-none">{{ __('Log In') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
