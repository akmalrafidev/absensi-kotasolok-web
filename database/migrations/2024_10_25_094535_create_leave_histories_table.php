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
        Schema::create('leave_histories', function (Blueprint $table) {
            $table->id("leave_history_id");
            $table->unsignedBigInteger("user_id");
            $table->string("leave_history_description")->nullable();
            $table->dateTime("leave_history_from");
            $table->dateTime("leave_history_to");
            $table->enum("leave_history_type", ["Sick", "Maternity", "Yearly", "Important Reasons"]); // to be delete = "Major", "Other"
            $table->string("leave_history_address");
            $table->string("leave_history_phone");
            $table->enum("leave_history_status", ["In Review", "Rejected", "Approved"]);
            $table->string("leave_history_approval_reason")->default("Belum ada data");
            $table->string("leave_history_approved_by")->nullable();
            $table->enum("leave_history_head_of_department_approval", ["In Review", "Rejected", "Approved"]);
            $table->string("leave_history_head_of_department_approval_reason")->default("Belum ada data");
            $table->string('leave_history_approval_file')->nullable();
            $table->timestamps();

            // $table->foreign('user_id')->references('user_id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leave_histories');
    }
};
