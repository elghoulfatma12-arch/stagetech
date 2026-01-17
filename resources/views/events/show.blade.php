@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <img src="{{ $event->image_path }}" class="card-img-top"
             style="height:400px; object-fit:cover;">

        <div class="card-body">
            <h3>{{ $event->title }}</h3>
            <p>{{ $event->description }}</p>

            <form method="POST"
                  action="{{ route('participant.events.reserve', $event->id) }}">
                @csrf
                <button class="btn btn-success">Réserver cet événement</button>
            </form>
        </div>
    </div>
</div>
@endsection


<h1>{{ $organisateur->nom }}</h1>

@if(session('success'))
    <div style="color:green;">{{ session('success') }}</div>
@endif

<h2>Mes événements</h2>

@forelse($events as $event)
    <div class="evenement">
        <h3>{{ $event->titre }}</h3>
        <p>Date: {{ $event->date }}</p>
        <p>Lieu: {{ $event->lieu }}</p>
        <p>{{ $event->description }}</p>
        @if($event->image_url)
            <img src="{{ $event->image_url }}" alt="Image" width="150">
        @endif
        <a href="{{ route('events.edit', $event) }}">Modifier</a>
        <form action="{{ route('events.destroy', $event) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer cet événement ?')">Supprimer</button>
        </form>
    </div>
@empty
    <p>Vous n'avez créé aucun événement pour le moment.</p>
@endforelse