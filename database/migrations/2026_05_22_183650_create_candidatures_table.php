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
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->onDelete('set null');
            $table->string('project_name')->nullable();
            $table->string('full_name')->nullable();
            $table->text('address')->nullable();
            $table->string('cin')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('education_level')->nullable();
            $table->string('profession')->nullable();
            $table->json('thematics')->nullable(); // JSON حيت كدير ليها json_encode
            $table->string('avancement')->nullable();
            $table->string('statut_juridique')->nullable();
            $table->text('description')->nullable();
            $table->text('beneficiaires')->nullable();
            $table->text('realisations')->nullable();
            $table->string('budget_estimation')->nullable();
            $table->text('innovation_side')->nullable();
            $table->text('expectations')->nullable();
            $table->string('status')->default('pending'); // pending, accepted, rejected
            $table->text('note_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
