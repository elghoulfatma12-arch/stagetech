<!-- resources/views/events/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Modifier l'événement</h1>
    <form action="{{ route('events.update', $event->id) }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf @method('PUT')
        <div class="mb-4">
            <input type="text" name="title" value="{{ $event->title }}" class="w-full border p-2 rounded">
        </div>
        <div class="mb-4">
            <input type="date" name="date" value="{{ $event->date }}" class="w-full border p-2 rounded">
        </div>
        <div class="mb-4">
            <input type="text" name="location" value="{{ $event->location }}" class="w-full border p-2 rounded">
        </div>
        <div class="mb-4">
            <textarea name="description" class="w-full border p-2 rounded">{{ $event->description }}</textarea>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Mettre à jour</button>
    </form>
</div>
@endsection