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
        Schema::create('chemicals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->float('total_mercury')->nullable();
            $table->float('lutein_zeaxanthin')->nullable();
            $table->float('urinary_cadmium')->nullable();
            $table->float('lycopene')->nullable();
            $table->float('vitamin_e')->nullable();
            $table->float('sodium')->nullable();
            $table->float('blood_lead')->nullable();
            $table->float('blood_cadmium')->nullable(); 
            $table->float('blood_selenium')->nullable(); 
            $table->float('vitamin_d')->nullable(); // 
            $table->float('blood_cobalt')->nullable(); 
            $table->float('vitamin_a')->nullable(); 
            $table->float('silicon')->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chemicals');
    }
};
