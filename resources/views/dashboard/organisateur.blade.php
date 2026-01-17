
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Tableau de bord Organisateur</h1>

    <a href="{{ route('events.index') }}" class="p-6 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600">
        Mes événements
    </a>
</div>
@endsection