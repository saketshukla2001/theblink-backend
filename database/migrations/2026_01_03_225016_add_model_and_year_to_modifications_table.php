<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('modifications', function (Blueprint $table) {

            if (!Schema::hasColumn('modifications', 'car_model_id')) {
                $table->unsignedBigInteger('car_model_id')
                      ->nullable()
                      ->after('id');
            }

            if (!Schema::hasColumn('modifications', 'car_model_year_id')) {
                $table->unsignedBigInteger('car_model_year_id')
                      ->nullable()
                      ->after('car_model_id');
            }
        });

        Schema::table('modifications', function (Blueprint $table) {

            if (!Schema::hasColumn('modifications', 'car_model_id')) return;

            $table->foreign('car_model_id')
                  ->references('id')
                  ->on('car_models')
                  ->onDelete('cascade');

            $table->foreign('car_model_year_id')
                  ->references('id')
                  ->on('car_model_years')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('modifications', function (Blueprint $table) {
            $table->dropForeign(['car_model_id']);
            $table->dropForeign(['car_model_year_id']);
            $table->dropColumn(['car_model_id', 'car_model_year_id']);
        });
    }
};
