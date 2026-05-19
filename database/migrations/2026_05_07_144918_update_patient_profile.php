<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('patient_profiles', 'height_cm')) {
                $table->decimal('height_cm', 5, 1)->nullable();
            }
            if (!Schema::hasColumn('patient_profiles', 'weight_kg')) {
                $table->decimal('weight_kg', 5, 1)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('patient_profiles', function (Blueprint $table) {
            $table->dropColumn(['height_cm', 'weight_kg']);
        });
    }
};