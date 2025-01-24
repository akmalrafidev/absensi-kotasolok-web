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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id('attendance_id');
            $table->integer('user_id');
            $table->integer('qr_code_id')->nullable();
            $table->integer('leave_history_id')->nullable();
            $table->enum('attendance_entry_status', ['On Time', 'Late', 'On Hold', 'Invalid', 'Leave'])->nullable();
            $table->enum('attendance_exit_status', ['On Time', 'Early Exit', 'Invalid', 'Leave'])->nullable();
            $table->string('attendance_entry_description')->nullable();
            $table->string('attendance_exit_description')->nullable();
            $table->boolean('attendance_is_work_outside')->nullable();
            $table->dateTime('attendance_entry_time', precision: 0)->nullable();
            $table->dateTime('attendance_exit_time', precision: 0)->nullable();
            $table->string('attendance_entry_lat_record')->nullable();
            $table->string('attendance_exit_lat_record')->nullable();
            $table->string('attendance_entry_long_record')->nullable();
            $table->string('attendance_exit_long_record')->nullable();
            $table->string('attendance_file_evidence')->nullable();
            $table->string('attendance_approved_by')->nullable();
            $table->string('attendance_logbook_rating')->nullable();
            $table->string('attendance_logbook_description')->nullable();
            $table->string('attendance_encrypted_device_id')->nullable();

            $table->timestamps();

            // $table->foreign('user_id')->references('user_id')->on('users');
            // $table->foreign('qr_code_id')->references('qr_code_id')->on('qr_codes');
            // $table->foreign('leave_history_id')->references('leave_history_id')->on('leave_histories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
