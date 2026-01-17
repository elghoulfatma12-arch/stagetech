<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller{
public function participantReservations(){
        $reservations = Reservation::where('user_id', auth()->id())->with('event')->get();
        return view('participant.reservations', compact('reservations'));
    }

    // Réserver 
    public function store(Event $event){
        if (!Reservation::where('user_id', auth()->id())->where('event_id', $event->id)->exists()) {
Reservation::create(['user_id' => auth()->id(),'event_id' => $event->id ]);
        }

        return redirect()->route('participant.reservations')->with('success', 'Réservation effectuée!');
    }

public function manage(Event $event){
        $reservations = $event-> Reservations()->with('user')->get();
        return view('organisateur.reservations', compact('event','reservations'));
    }

public function updateStatus(Request $request, $reservationId) {
        $reservation = Reservation::findOrFail($reservationId);
        $reservation->status = $request->status;
        $reservation->save();

        return back();
    }
}
