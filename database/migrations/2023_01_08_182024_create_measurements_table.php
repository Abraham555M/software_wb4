<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMeasurementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('measurement', function (Blueprint $table) {
            $table->bigIncrements('measurement_id');
            $table->integer('sensor_id')->nullable();
            $table->integer('slot_id')->nullable();
            $table->timestamp('measurement_date')->useCurrent();
            $table->decimal('measurement_value', 10, 4)->nullable();
            $table->integer('measurement_status')->nullable();;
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
        Schema::dropIfExists('measurement');
    }
}
