<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable{
    
protected $fillable = ['name','email','password','role', ];


protected $hidden = ['password','remember_token', ];


protected function casts(): array {
return ['email_verified_at' => 'datetime','password' => 'hashed', ];
    }

public function events(){
    return $this->belongsToMany(Event::class);
    return $this->hasMany(Event::class);
}
// app/Models/User.php

public function roles(){
    return $this->belongsToMany(RoleMiddleware::class);
}

public function hasRole(string $role): bool{
    return $this->roles()->where('name', $role)->exists();
}

}
