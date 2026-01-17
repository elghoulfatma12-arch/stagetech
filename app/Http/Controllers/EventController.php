<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\User;

class EventController extends Controller{

public function index() {
        $events = Event::all();
        return view('events.index', compact('events'));
    }

public function create() {
        return view('events.create');
    }



public function store(Request $request){
$request->validate(['titre' => 'required','date' => 'required|date','lieu' => 'required','description' => 'nullable','image_url' => 'nullable|url','organisateur_id' => 'required|exists:organisateurs,id',]);
    // إنشاء الحدث
    $event = Event::create($request->all());

    // بعد الإنشاء، إعادة التوجيه مباشرة لصفحة المنظم
return redirect()->route('organisateur.show', $event->organisateur_id)  ->with('success', 'Événement créé avec succès !');
}
public function join(Request $request){
        $request->validate(['code' => 'required|string']);

        $event = Event::where('code', $request->code)->first();

        if (!$event) {
            return back()->with('error', 'Code incorrect');
        }

        // éviter double inscription
        if (auth()->user()->events()->where('event_id', $event->id)->exists()) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement');
        }

        auth()->user()->events()->attach($event->id);

        return back()->with('success', 'Inscription réussie');
    }

public function destroy(Event $event) {
        $event->delete();

        return back()->with('success', 'Événement supprimé');
    }

public function show(Event $event) {
        return view('events.show', compact('event'));
    }

public function participantIndex(Request $request){
        $query = Event::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }

        $events = $query->orderBy('date')->paginate(9);

        return view('events.participant', compact('events'));
    }
public function showParticipant(Event $event){
    return view('participant.show', compact('event'));
}

    // CRUD Organisateur standard (index, create, store, edit, update, destroy)
}
