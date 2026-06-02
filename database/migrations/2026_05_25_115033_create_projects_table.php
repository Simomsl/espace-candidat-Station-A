<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            // L-gla9a m3a la candidature dyal l-candidat connecte
            $table->foreignId('candidature_id')->constrained('candidatures')->cascadeOnDelete();
            
            $table->string('title');
            $table->text('description');
            
            // Hna fin an-sauvegardo l-matériel b format JSON (sahla o bla ma n-creéw table khr)
            // ghadi t-sauvegarda fiha b7al hka: [{"name":"PC","qty":2,"price":5000}]
            $table->json('materials')->nullable(); 
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};