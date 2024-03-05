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
        Schema::create('block_group', function (Blueprint $table) {
            $table->bigIncrements('block_group_id');
            $table->string('block_group_name')->nullable();
            $table->integer('user_id_owner')->nullable();
            $table->integer('block_group_contador')->nullable();
            $table->integer('block_group_status')->nullable();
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
        Schema::dropIfExists('block_group');
    }
};
