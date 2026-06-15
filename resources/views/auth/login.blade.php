@extends('layouts.app')

@section('title', 'Login')

@section('content')

<style>
    body {
        background: #f1f4fb;
        font-family: 'Poppins', sans-serif;
    }

    .login-wrapper {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        padding: 35px;
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.70);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.35);
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-title {
        font-weight: 700;
        font-size: 26px;
        text-align: center;
        color: #0d6efd;
        margin-bottom: 10px;
    }

    .form-label {
        font-weight: 500;
        color: #4a5568;
    }

    .form-control {
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.65);
        border: 1px solid rgba(0, 0, 0, 0.1);
        transition: all .2s ease;
    }

    .form-control:focus {
        border-color: #0d6efd90;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
    }

    .btn-login {
        width: 100%;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #0d6efd, #5a8dff);
        border: none;
        color: white;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.25);
        transition: .25s;
    }

    .btn-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(13, 110, 253, 0.35);
    }

    .divider {
        text-align: center;
        color: #6c757d;
        font-size: 14px;
    }

    .btn-register {
        width: 100%;
        height: 48px;
        border-radius: 14px;
        border: 2px solid #0d6efd;
        color: #0d6efd;
        font-weight: 600;
        background: transparent;
        transition: .25s;
    }

    .btn-register:hover {
        background: #0d6efd;
        color: white;
        transform: translateY(-3px);
    }
</style>

<div class="container login-wrapper">
    <div class="login-card">

        <h2 class="login-title">Login</h2>

        <form action="{{ url('/login') }}" method="post">
            @csrf

            <div class="mb-3">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="email" name="email" id="inputEmail"
                       value="{{ old('email') }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="inputPassword" class="form-label">Password</label>
                <input type="password" name="password" id="inputPassword"
                       class="form-control">
            </div>

            <button type="submit" class="btn-login mt-2">Login</button>

            <p class="divider my-3">atau</p>

            <button type="reset" class="btn-register">Register</button>

        </form>

    </div>
</div>

@endsection
