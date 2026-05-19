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
        Schema::create('kidney_medications', function (Blueprint $table) {
            $table->id();
            $table->string('trade_name'); // الاسم التجاري (مثل: Co-Aprovel)
            $table->string('generic_name'); // الاسم العلمي (مثل: Irbesartan)
            $table->string('category'); // الفئة (الضغط، مدرات البول، إلخ)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kidney_medications');
    }
};
