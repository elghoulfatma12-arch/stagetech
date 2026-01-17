<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class participant extends Model{
    
public function reservations(){
        return $this->hasMany(Reservation::class);
    }
}
