@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-center mb-4">🎉 Explorer les événements</h2>

    <!-- Search -->
    <form method="GET" action="{{ route('participant.events') }}" class="mb-4">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="🔍 Rechercher un événement...">
    </form>

    <div class="row">
        @foreach($events as $event)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $event->image_path }}" class="card-img-top" style="height:300px; object-fit:cover;" alt="{{ $event->title }}">
                <div class="card-body">
                    <h5>{{ $event->title }}</h5>
                    <p>{{ Str::limit($event->description, 100) }}</p>
                </div>
                <div class="card-footer text-center">
                    <form method="POST" action="{{ route('events.reserve', $event->id) }}">
                        @csrf
                        <button class="btn btn-success">Réserver</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection