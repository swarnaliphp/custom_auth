@extends('layouts.auth')

@section('title','Forgot Password')

@section('auth')
<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <h4 class="text-center fw-bold mb-3">
                        Forgot Password?
                    </h4>

                    <p class="text-center text-muted small mb-4">
                        Enter your registered email address.<br>
                        We will send you a password reset link.
                    </p>

                    @if(session('success'))
                        <div class="alert alert-success text-center">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger text-center">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reset-link') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="Enter your email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary rounded-pill">
                                Send Reset Link
                            </button>
                        </div>
                    </form>

                 
                    <div class="text-center mb-2">
                        <form method="POST" action="{{ route('resend-link') }}">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('email') }}">
                            <button type="submit" class="btn btn-link p-0 text-decoration-none small">
                                Resend reset link
                            </button>
                        </form>
                    </div>
                 

                </div>
            </div>

            <p class="text-center text-muted small mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold me-3">
                    Back to Login
                </a>
                
            </p>

        </div>
    </div>
</div>
@endsection
