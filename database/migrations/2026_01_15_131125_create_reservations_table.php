<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{

public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('participant_id')->constrained('users');
    $table->foreignId('event_id')->constrained();
    $table->datetime('date_reservation');
    $table->timestamps();
});
    }


public function down(): void {
        Schema::dropIfExists('reservations');
    }
};
