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
            $table->uuid('attendances_id')->primary();
            $table->uuid('user_id');
            $table->uuid('qr_code_id');
            $table->dateTime('attendance_entry_time', precision: 0);
            $table->dateTime('attendance_exit_time', precision: 0);
            $table->enum('attendance_entry_status', ['On Time', 'Late', 'On Hold', 'Invalid']);
            $table->enum('attendance_exit_status', ['On Time', 'Early Exit', 'Invalid']);
            $table->string('attendance_entry_lat_record');
            $table->string('attendance_exit_lat_record');
            $table->string('attendance_entry_long_record');
            $table->string('attendance_exit_long_record');
            $table->string('attendance_description');
            $table->string('attendance_is_work_outside');
            $table->string('attendance_file_evidence');
            $table->string('attendance_work_log');
            $table->string('attendance_encrypted_device_id');
            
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
        Schema::dropIfExists('attendances');
    }
};
