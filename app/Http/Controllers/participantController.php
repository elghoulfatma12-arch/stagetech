<?php

namespace App\Http\Controllers;


use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ParticipantController extends Controller{
public function __construct() {
        $this->middleware(['auth','role:participant']);
    }

    // Dashboard participant
public function index(){
        $reservations = Reservation::where('participant_id', auth()->id())->with('event')->get();
        return view('participant.dashboard', compact('reservations'));
    }

    // Réserver un événement
public function reserver(Event $event) {
$alreadyReserved = Reservation::where('participant_id', auth()->id()) ->exists();

        if ($alreadyReserved) {
            return back()->with('error', 'Vous avez déjà réservé cet événement.');
        }

Reservation::create(['participant_id' => auth()->id()  ]);

        return back()->with('success', 'Réservation effectuée avec succès !');
    }

    // Voir les événements disponibles
public function eventsDisponibles() {
        $events = Event::all();
        return view('events.index', compact('events'));
    }
}