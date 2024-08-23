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
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->uuid('qr_code_id')->primary();
            $table->string('qr_code_session_unique_code')->unique();
            $table->dateTime('qr_code_valid_by', precision: 0);
            $table->dateTime('qr_code_valid_until', precision: 0);
            $table->boolean('qr_code_valid_check');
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
        Schema::dropIfExists('qr_codes');
    }
};
