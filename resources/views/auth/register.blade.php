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
        background: #eee8e8;
        border-radius: 30px;
        padding: 60px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .auth-card h3 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: bold;
    }

    .auth-card .form-control,
    .auth-card .form-select {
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

        <h3>Créer un compte</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nom --}}
            <div class="mb-3">
                <label>Nom complet</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            {{-- Role --}}
            <div class="mb-3">
                <label>Rôle</label>
                <select name="role" class="form-select" required>
                    <option value="">choinir un role</option>
                    <option value="participant">Participant</option>
                    <option value="organisateur">Organisateur</option>
                </select>
            </div>

            {{-- Mot de passe --}}
            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            {{-- Confirmation --}}
            <div class="mb-3">
                <label>Confirmer mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button class="btn btn-success auth-btn">
                S'inscrire
            </button>
        </form>

        <div class="auth-footer">
            Déjà inscrit ?
            <a href="{{ route('login') }}">Se connecter</a>
        </div>

    </div>
</div>

@endsection