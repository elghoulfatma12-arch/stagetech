<!-- resources/views/events/index.blade.php -->
@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold"></h1>
        <a href="{{ route('events.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600"></a>
    </div>

    <table class="min-w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4"></th>
                <th class="py-2 px-4"></th>
                <th class="py-2 px-4"></th>
                <th class="py-2 px-4"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($events as $event)
            <tr class="border-b">
                <td class="py-2 px-4">{{ $event->title }}</td>
                <td class="py-2 px-4">{{ $event->date }}</td>
                <td class="py-2 px-4">{{ $event->location }}</td>
                <td class="py-2 px-4">
                    <a href="{{ route('events.edit', $event->id) }}" class="text-blue-500 hover:underline mr-2"></a>
                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline"></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection