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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            //tiket kié a une résa
            $table->foreignId('reservation_id')->constrained('reservations')->onDelete('cascade');
            //ticket lie a un vol
            $table->foreignId('flight_id')->constrained('flights');
            //ticket lie a un vol retour
            $table->foreignId('return_flight_id')->nullable()->constrained('flights');
            //coordonnee du passager
            $table->string('passager_first_name');
            $table->string('passager_last_name');
            $table->string('passager_email');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
