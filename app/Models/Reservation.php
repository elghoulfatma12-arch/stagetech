<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model{
protected $fillable = ['participant_id','evenement_id','date_reservation' ];

public function participant(){
        return $this->belongsTo(Participant::class);
    }

public function evenement() {
        return $this->belongsTo(Event::class);
    }
    
}
