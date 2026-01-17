<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categorie extends Model{
    // protected $fillable = ['nom'];

public function evenements(){
        return $this->hasMany(Event::class);
    }
}
