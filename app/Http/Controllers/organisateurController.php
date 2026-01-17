<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Event;
use Illuminate\Http\Request;

class OrganisateurController extends Controller{
    // Protection avec auth + rôle middleware
public function __construct(){
        $this->middleware(['auth', 'role:organisateur']);
    }

    // Dashboard
public function index() {
$events = Event::where('organisateur_id');
        return view('organisateur.dashboard', compact('events'));
    }

    // Page création événement
public function create() {
        return view('events.create');
    }

    // Stocker événement
public function store(Request $request) {
$request->validate(['titre' => 'required|string|max:255','date' => 'required|date','lieu' => 'required|string|max:255',  ]);

Event::create(['titre' => $request->titre,'date' => $request->date,'lieu' => $request->lieu ]);

return redirect()->route('organisateur.dashboard')->with('success', 'Événement créé avec succès !');
    }

    // Éditer événement
public function edit(Event $event) {
$this->authorize('update', $event); // Politique si souhaité;
        return view('events.edit', compact('events'));
    }

    // Mettre à jour événement
public function update(Request $request, Event $event) {
        $this->authorize('update', $event);

$request->validate(['titre' => 'required|string|max:255','date' => 'required|date','lieu' => 'required|string|max:255' ]);

        $event->update($request->all());

return redirect()->route('organisateur.dashboard') ->with('success', 'Événement mis à jour !');
    }

    // Supprimer événement
public function destroy(Event $event) {
        $this->authorize('delete', $event);
        $event->delete();

        return back()->with('success', 'Événement supprimé !');
    }
}