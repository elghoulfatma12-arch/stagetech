<!-- resources/views/events/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Créer un événement</h1>
    <form action="{{ route('events.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        <div class="mb-4">
            <input type="text" name="title" placeholder="Titre" class="w-full border p-2 rounded">
        </div>
        <div class="mb-4">
            <input type="date" name="date" class="w-full border p-2 rounded">
        </div>
        <div class="mb-4">
            <input type="text" name="location" placeholder="Lieu" class="w-full border p-2 rounded">
        </div>
        <div class="mb-4">
            <textarea name="description" placeholder="Description" class="w-full border p-2 rounded"></textarea>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Créer</button>
    </form>
</div>
@endsection