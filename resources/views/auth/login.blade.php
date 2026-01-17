@extends('layouts.app')

@section('content')

<style>
    .auth-container {
        min-height: 100vh;
        background: linear-gradient(120deg, #4e73df, #1cc88a);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .auth-card {
        background: #fff;
        border-radius: 12px;
        padding: 60px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .auth-card h3 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
    }

    .auth-card .form-control {
        border-radius: 8px;
    }

    .auth-btn {
        width: 100%;
        border-radius: 8px;
        font-weight: bold;
    }

    .auth-footer {
        text-align: center;
        margin-top: 15px;
        font-size: 14px;
    }
</style>

<div class="auth-container">
    <div class="auth-card">

        <h3>Connexion</h3>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required autofocus>
            </div>

            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label">
                    Se souvenir de moi
                </label>
            </div>

            <button class="btn btn-primary auth-btn">
                Se connecter
            </button>
        </form>

        <div class="auth-footer">
            Pas encore de compte ?
            <a href="{{ route('register') }}">S'inscrire</a>
        </div>

    </div>
</div>

@endsection