@extends('layouts.app')

@section('content')

<style>
    .home-hero {
        min-height: 80vh;
        background: linear-gradient(120deg, #4e73df, #1cc88a);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-align: center;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        padding: 50px 20px;
    }

    .home-hero h1 {
        font-size: 2.8rem;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .home-hero p {
        font-size: 1.2rem;
        margin-bottom: 30px;
    }

    .home-hero .btn {
        border-radius: 8px;
        font-weight: bold;
        padding: 10px 25px;
        transition: all 0.3s;
    }

    .home-hero .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    @media (max-width: 768px) {
        .home-hero h1 {
            font-size: 2rem;
        }
        .home-hero p {
            font-size: 1rem;
        }
    }
</style>


<div class="container mt-5">
    <div class="home-hero">
        <div>
            <h1>Bienvenue sur systeme de gestion evenement</h1>
            <p>Découvrez, créez et inscrivez-vous à tous vos événements facilement</p>

                  @auth
<div class="container mt-5">
    <div class="row justify-content-center">

        {{-- ORGANISATEUR --}}
        @if(auth()->user()->role === 'organisateur')
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-plus display-4 text-success"></i>
                    <h5 class="card-title mt-3">Créer un événement</h5>
                    <p class="card-text">Ajoutez et gérez vos événements facilement</p>
                    <a href="{{ route('events.create') }}" class="btn btn-success">
                        Créer
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-list-task display-4 text-primary"></i>
                    <h5 class="card-title mt-3">Mes événements</h5>
                    <p class="card-text">Voir la liste de vos événements</p>
                    <a href="{{ route('events.index') }}" class="btn btn-primary">
                        Voir
                    </a>
                </div>
            </div>
        </div>
        @endif

        {{-- PARTICIPANT --}}
        @if(auth()->user()->role === 'participant')
        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-event display-4 text-info"></i>
                    <h5 class="card-title mt-3">Événements disponibles</h5>
                    <p class="card-text">Découvrez les événements disponibles</p>
                    <a href="{{ route('events.index') }}" class="btn btn-info">
                        Explorer
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <i class="bi bi-bookmark-check display-4 text-success"></i>
                    <h5 class="card-title mt-3">Mes réservations</h5>
                    <p class="card-text">Consultez vos réservations</p>
                    <a href="{{ route('participant.dashboard') }}" class="btn btn-success">
                        Voir
                    </a>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endauth
            
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">Accéder au Dashboard</a>
          
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-lg me-2">Se connecter</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">S’inscrire</a>
            @endauth
        </div>
    </div>
</div>



@endsection
