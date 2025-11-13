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
        Schema::create('osoby', function (Blueprint $table) {
            $table->id();
            $table->string('imie', 50);
            $table->string('nazwisko');
            $table->date('data_urodzenia');
            $table->foreignId('miejscowosc_id')->constrained('miejscowosci');
            $table->foreignId('firma_id')->constrained('firmy');
            $table->foreignId('oddzial_firmy_id')->constrained('oddzialy_firmy');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('osoby');
    }
};
