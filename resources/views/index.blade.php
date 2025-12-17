@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center"
                             style="width: 90px; height: 90px; font-size: 36px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                    <h2 class="fw-bold mb-2">
                        Welcome, {{ Auth::user()->name }}
                    </h2>
                    <p class="text-muted mb-4">
                        You are successfully logged in to your dashboard.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                       
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger px-4">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

