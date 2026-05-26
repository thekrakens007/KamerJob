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
        Schema::create('competencedoffres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offre_id');
            $table->foreignId('competence_id');
            $table->timestamps();

            $table->foreign('offre_id')->references('id')->on('offre_emplois')->onDelete('restrict');
            $table->foreign('competence_id')->references('id')->on('competences')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competencedoffres');
    }
};
