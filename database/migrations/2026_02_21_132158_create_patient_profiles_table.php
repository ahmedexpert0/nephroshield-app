<?php
// database/migrations/2024_xxxxxx_update_patient_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // First-time static fields (filled by doctor during registration)
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->integer('birth_year')->nullable(); // Year only, for privacy
            $table->tinyInteger('bpq020')->nullable()->comment('Hypertension: 1=Yes, 2=No');
            $table->tinyInteger('diq010')->nullable()->comment('Diabetes: 1=Yes, 2=No, 3=Borderline');
            $table->boolean('has_diabetes_med')->default(false);
            $table->boolean('has_nsaid')->default(false);
            $table->boolean('has_ace_arb')->default(false);
            $table->integer('total_medications')->default(0);
            
            // Remove old fields that are now dynamic
            // 'weight', 'height', 'smoking_status', 'physical_activity_level', 'age', 'mariage'
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_profiles');
    }
};