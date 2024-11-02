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
            $table->id('attendances_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('qr_code_id');
            $table->unsignedBigInteger('leave_history_id');
            $table->enum('attendance_entry_status', ['On Time', 'Late', 'On Hold', 'Invalid']);
            $table->enum('attendance_exit_status', ['On Time', 'Early Exit', 'Invalid']);
            $table->string('attendance_entry_description');
            $table->string('attendance_exit_description');
            $table->boolean('attendance_is_work_outside');
            $table->dateTime('attendance_entry_time', precision: 0);
            $table->dateTime('attendance_exit_time', precision: 0);
            $table->string('attendance_entry_lat_record');
            $table->string('attendance_exit_lat_record');
            $table->string('attendance_entry_long_record');
            $table->string('attendance_exit_long_record');
            $table->string('attendance_file_evidence');
            $table->string('attendance_approved_by');
            $table->string('attendance_encrypted_device_id');
            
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
