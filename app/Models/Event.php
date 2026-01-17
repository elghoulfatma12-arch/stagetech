<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model{
    use HasFactory;


protected $fillable = ['titre','description','date','lieu','organisateur_id','categorie_id','image_url','user_id'];

public function organisateur() {
        return $this->belongsTo(Organisateur::class);
    }

public function categorie(){
        return $this->belongsTo(Categorie::class);
    }

public function reservations(){
        return $this->hasMany(Reservation::class);
    }
    
    // علاقة الحدث بالمستخدم
public function user(){
        return $this->belongsTo(User::class);
    }
}
