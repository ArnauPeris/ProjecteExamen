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
        Schema::create('alumnes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('cognoms');
            $table->string('dni')->unique();
            $table->date('data_naixement');
            $table->string('telefon')->nullable();
            $table->unsignedBigInteger('grup_id')->nullable();
            $table->foreign('grup_id')->references('id')->on('grups');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropForeign('grup_id');
        Schema::dropIfExists('alumnes');
    }
};
