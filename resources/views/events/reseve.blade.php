@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">🎉 Mes Réservations</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse($reservations as $reservation)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $reservation->event->image_path }}" class="card-img-top" style="height:300px; object-fit:cover;" alt="{{ $reservation->event->title }}">
                    <div class="card-body">
                        <h5>{{ $reservation->event->title }}</h5>
                        <p>{{ Str::limit($reservation->event->description, 100) }}</p>
                    </div>
                    <div class="card-footer text-center">
                        <form method="POST" action="{{ route('participant.events.unregister', $reservation->event->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Annuler</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">❌ Vous n'avez réservé aucun événement.</p>
        @endforelse
    </div>
</div>
@endsection