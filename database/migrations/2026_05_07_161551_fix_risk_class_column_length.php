<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Check if the table exists and column exists before modifying
        if (Schema::hasTable('predictions')) {
            Schema::table('predictions', function (Blueprint $table) {
                // Change risk_class column to have longer length if needed
                if (Schema::hasColumn('predictions', 'risk_class')) {
                    $table->string('risk_class', 100)->nullable()->change();
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('predictions') && Schema::hasColumn('predictions', 'risk_class')) {
            Schema::table('predictions', function (Blueprint $table) {
                $table->string('risk_class', 45)->nullable()->change();
            });
        }
    }
};