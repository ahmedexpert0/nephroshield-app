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
        Schema::create('clinical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->float('egfr')->nullable();
            $table->float('creatinine')->nullable();
            $table->float('urea')->nullable(); //Urea Nitrogen
            $table->float('albumin')->nullable();
            $table->float('uric_acid')->nullable();

            $table->integer('systolic_bp')->nullable();
            $table->integer('diastolic_bp')->nullable();

            $table->float('cholesterol')->nullable();
            $table->float('triglycerides')->nullable();
            $table->float('hemoglobin')->nullable();
            $table->float('glycohemoglobin')->nullable();

            $table->float('waist_circumference')->nullable();

            $table->date('recorded_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinical_records');
    }
};
