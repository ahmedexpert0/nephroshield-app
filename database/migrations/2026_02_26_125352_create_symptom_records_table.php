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
        Schema::create('symptom_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // الأعراض الأساسية للفشل الكلوي
        $table->boolean('fatigue')->default(false);          // تعب
        $table->boolean('swelling')->default(false);         // تورم (Edema)
        $table->boolean('nausea')->default(false);           // غثيان
        $table->boolean('low_urine')->default(false);        // قلة التبول
        $table->boolean('shortness_of_breath')->default(false); // ضيق تنفس
        
        $table->integer('severity')->default(1); // من 1 لـ 10
        $table->text('notes')->nullable();
        $table->date('recorded_at');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('symptom_records');
    }
};
