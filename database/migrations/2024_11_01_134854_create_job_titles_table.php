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
        // Schema::create('job_titles', function (Blueprint $table) {
        //     $table->id('job_title_id');
        //     $table->uuid('work_unit_id');
        //     $table->string('job_title_name');
        //     $table->enum('job_title_role', ["Admin", "Head of Department", "Secretary", "Head of Sub Unit" , "Head of Unit", "Employee"])->default("Employee");
        //     $table->integer('job_title_level');
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_titles');
    }
};
