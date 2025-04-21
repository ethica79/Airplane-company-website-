<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            //ref aux aéroports pour le depart et l'arrive
            $table->foreignId('departure_airport_id')->constrained('airports');
            $table->foreignId('arrival_airport_id')->constrained('airports');
            //Horaire de depart et arrivee
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            //Numéro de vol
            $table->string('flight_number')->unique();
            //Prix du vol
            $table->decimal('price', 8, 2);
            //Nombre de places disponible
            $table->unsignedInteger('available_seats');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
