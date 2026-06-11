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
        Schema::create('alumne_modul', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alumne_id');
            $table->unsignedBigInteger('modul_id');
            $table->foreign('alumne_id')->references('id')->on('alumnes');
            $table->foreign('modul_id')->references('id')->on('moduls');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropForeign('alumne_id');
        Schema::dropForeign('modul_id');
        Schema::dropIfExists('alumne_modul');
    }
};
