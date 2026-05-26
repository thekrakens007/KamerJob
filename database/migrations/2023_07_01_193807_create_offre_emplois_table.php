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
        Schema::create('offre_emplois', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('description');
            $table->string('salaire');
            $table->date('date_publication');
            $table->foreignId('localite_id');
            $table->foreignId('user_id');
            $table->string('image')->nullable();
            $table->foreignId('souscategorie_id');
            $table->timestamps();

            $table->foreign('localite_id')->references('id')->on('localites')->onDelete('restrict');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('souscategorie_id')->references('id')->on('sous_categories')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offre_emplois');
    }
};
