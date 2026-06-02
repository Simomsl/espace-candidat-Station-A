@extends('layouts.dashboard')

@section('title', __('Profile Settings - Station A'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Account & Settings') }}</h1>
    <p class="text-muted">{{ __('Manage your personal details, email preferences, and password security.') }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-premium p-4 p-md-5">
            <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-user-gear text-primary me-2"></i>{{ __('Founder Information') }}</h4>

            @if ($errors->any())<div class="alert alert-danger border-0 shadow-sm rounded-4 py-2 mb-4" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)<li><small>{{ $error }}</small></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('candidate.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">{{ __('Founder Name') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-user text-muted"></i></span>
                        <input type="text" name="name" class="form-control form-control-premium border-start-0 rounded-end-3" value="{{ old('name', $user->name) }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">{{ __('Work Email Address') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-envelope text-muted"></i></span>
                        <input type="email" name="email" class="form-control form-control-premium border-start-0 rounded-end-3" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>

                <hr class="my-4">
                
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-lock text-cyan me-2"></i>{{ __('Change Password (Optional)') }}</h5>
                <p class="text-muted small mb-4">{{ __('Leave these fields blank if you do not wish to update your current login password.') }}</p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">{{ __('New Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="{{ __('New Password') }}">
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label fw-semibold">{{ __('Confirm New Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="fa-solid fa-check-double text-muted"></i></span>
                            <input type="password" name="password_confirmation" class="form-control form-control-premium border-start-0 rounded-end-3" placeholder="{{ __('Confirm Password') }}">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-gradient px-4 py-2.5 rounded-3 fw-bold">{{ __('Save Profile Changes') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
