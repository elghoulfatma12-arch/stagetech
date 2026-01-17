@extends('layouts.app')


@section('content')
<div class="container">
    <h1>Dashboard</h1>
</div>
@endsection


@section('content')

<style>
    .dashboard-card {
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.2);
    }
</style>

<div class="container mt-5">
    <h2 class="mb-4">Bienvenue {{ auth()->user()->name }}</h2>

    <div class="row">

        {{-- Carte Création événement (organisateur seulement) --}}
        @if(auth()->user()->role == 'organisateur')
        <div class="col-md-4 mb-4">
            <div class="dashboard-card bg-primary text-white p-4 rounded shadow">
                <h4>Créer un événement</h4>
                <a href="{{ route('events.create') }}" class="btn btn-light mt-3">Accéder</a>
            </div>
        </div>
        @endif

        {{-- Voir les événements (tous les utilisateurs) --}}
        <div class="col-md-4 mb-4">
            <div class="dashboard-card bg-success text-white p-4 rounded shadow">
                <h4>Voir les événements</h4>
                <a href="{{ route('events.index') }}" class="btn btn-light mt-3">Accéder</a>
            </div>
        </div>

        {{-- Mon profil (tous les utilisateurs) --}}
        <div class="col-md-4 mb-4">
            <div class="dashboard-card bg-dark text-white p-4 rounded shadow">
                <h4>Mon profil</h4>
                <a href="#" class="btn btn-light mt-3">Accéder</a>
            </div>
        </div>

    </div>
</div>

@endsection