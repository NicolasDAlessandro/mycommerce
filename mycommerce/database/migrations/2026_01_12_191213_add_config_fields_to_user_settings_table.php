<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->string('language')->default('es');
            $table->string('currency')->default('ARS');
            $table->string('theme')->default('light');
            $table->json('custom_columns')->nullable();
        });
    }

    public function down()
    {
        Schema::table('user_settings', function (Blueprint $table) {
            $table->dropColumn(['language', 'currency', 'theme', 'custom_columns']);
        });
    }

};
