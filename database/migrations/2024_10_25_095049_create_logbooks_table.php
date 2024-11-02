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
    // public function up()
    // {
    //     Schema::create('logbooks', function (Blueprint $table) {
    //         $table->uuid("logbook_id")->primary();
    //         $table->uuid("attendance_id");
    //         $table->tinyInteger("logbook_rate");
    //         $table->text("logbook_description");
    //         $table->timestamps();

    //         // $table->foreign('attendance_id')->references('attendance_id')->on('attendance');
    //     });
    // }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('logbooks');
    }
};
