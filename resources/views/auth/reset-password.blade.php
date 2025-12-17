@extends('layouts.auth')
@section('title','Reset Password')
@section('auth')

<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">

                    <h4 class="text-center fw-bold mb-3">
                        Reset Password
                    </h4>

                    <p class="text-center text-muted small mb-4">
                        Enter your new password below.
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
                   
                    <form method="POST" action="{{ route('post.reset-password') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email"
                                   name="email"
                                   value="{{ session('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   readonly>
                            @error('email')
                               <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter new password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Confirm password">
                        </div>


                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary rounded-pill">
                                Update Password
                            </button>
                        </div>

                    </form>

                </div>
            </div>

         
            <p class="text-center text-muted small mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                    Back to Login
                </a>
            </p>

        </div>
    </div>
</div>
@endsection
