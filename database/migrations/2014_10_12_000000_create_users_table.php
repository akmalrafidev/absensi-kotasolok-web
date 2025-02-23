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
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->unsignedBigInteger('office_id');
            $table->string('user_nip')->unique();
            $table->string('user_password');
            $table->string('user_first_name');
            $table->string('user_last_name');
            $table->string('email')->unique();
            $table->string('user_phone_number')->nullable();
            $table->string('user_job_title')->nullable();
            $table->string('user_work_unit')->nullable();
            $table->string('user_work_period')->nullable();
            $table->string('user_photo_url')->nullable();
            // $table->boolean("user_is_on_leave")->default(false);
            $table->integer('user_n2_leave_quota')->default(0);
            $table->integer('user_n1_leave_quota')->default(0);
            $table->integer('user_n0_leave_quota')->default(0);
            $table->rememberToken();
            $table->timestamps();

            $table->softDeletes();


            // $table->foreign('office_id')->references('office_id')->on('offices');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
