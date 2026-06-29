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
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('location')->nullable()->after('description');
        });

        Schema::table('training_sessions', function (Blueprint $table) {
            $table->string('location')->nullable()->after('session_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn('location');
        });

        Schema::table('training_sessions', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};
