<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsTablePersons extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->unsignedBigInteger('colombian_department_id');
            $table->foreign('colombian_department_id')
                ->references('id')
                ->on('colombian_departments');
            $table->unsignedBigInteger('colombian_city_id');
            $table->foreign('colombian_city_id')
                ->references('id')
                ->on('colombian_cities');
            $table->dropColumn('city');
            $table->string('password')->nullable();
            $table->unsignedBigInteger('store_id')->nullable();
            $table->foreign('store_id')
                ->references('id')
                ->on('stores');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->dropForeign(['colombian_city_id']);
            $table->dropForeign(['colombian_department_id']);
            $table->dropForeign(['store_id']);
        });
    }
}
