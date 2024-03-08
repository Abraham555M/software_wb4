<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('block_group_detail', function (Blueprint $table) {
            $table->bigIncrements('bgd_id');
            $table->integer('block_group_id')->nullable();
            $table->integer('block_id')->nullable();
            $table->integer('user_status')->nullable();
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
        Schema::dropIfExists('block_group_detail');
    }
};
