<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableColmbianCities extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('colombian_cities', function (Blueprint $table) {
            $table->id();
            $table->string('city');
            $table->tinyInteger('status');
            $table->unsignedBigInteger('colombian_department_id');
            $table->foreign('colombian_department_id')
                ->references('id')
                ->on('colombian_departments');
            $table->tinyInteger('especial_address')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('colombian_cities');
    }
}
