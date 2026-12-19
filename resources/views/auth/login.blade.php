@extends('layouts.app')
@section('title', 'Login Portal')

@section('content')
<div class="container d-flex flex-column justify-content-center align-items-center min-vh-100 py-4">
    <div class="card-dark p-4 p-md-5 shadow-lg" style="width: 100%; max-width: 440px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold tracking-wide mb-1">Guest Registration</h3>
            <p class="text-emerald small mb-0">Residential Community Guest System (RW 05)</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Email or WhatsApp Number</label>
                <input type="text" name="login_id" value="{{ old('login_id') }}"
                       class="form-control form-control-dark py-2"
                       placeholder="Email or WhatsApp Number" required autofocus>
            </div>

            <div class="mb-2">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password"
                       class="form-control form-control-dark py-2"
                       placeholder="Password" required>
            </div>

            <div class="text-end mb-4">
                <a href="#helpInfo" data-bs-toggle="collapse" class="text-emerald small text-decoration-none">Forgot password?</a>
            </div>

            <button type="submit" class="btn btn-emerald w-100 py-2 mb-3">
                Sign In to Portal
            </button>
        </form>

        <div class="text-center">
            <a href="#helpInfo" data-bs-toggle="collapse" class="text-emerald small text-decoration-none">
                Closed-Loop Access: Need account? Contact Admin RW via WhatsApp
            </a>
            <div class="collapse mt-3" id="helpInfo">
                <div class="p-2 rounded small text-start" style="background:#0e1813; border:1px solid #2d4a3a;">
                    <div class="fw-bold text-emerald mb-1">Demo Accounts (Password: password123):</div>
                    <div>• <strong>Resident:</strong> resident@neighborhood.com</div>
                    <div>• <strong>Admin RW:</strong> admin@laportamu.id</div>
                    <div>• <strong>Security:</strong> security@laportamu.id</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection