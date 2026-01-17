<?php
namespace App\Http\Controllers;
use App\Models\Registrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller{
    public function store($eventId) {
        registrations::create(['user_id'=>auth()->id(),'event_id'=>$eventId]);
        return back()->with('success','Inscription réussie');
    }

    public function destroy($eventId) {
registrations::where('user_id',auth()->id())  ->where('event_id',$eventId)->delete();
        return back()->with('success','Inscription annulée');
    }
}