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
        Schema::create('org_units', function (Blueprint $table) {
            $table->id('org_unit_id'); // BIGINT auto-increment
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('org_unit_id')->on('org_units')->nullOnDelete();
            $table->unsignedBigInteger('office_id');
            $table->foreign('office_id')->references('office_id')->on('offices')->onDelete('cascade');
            $table->string('org_unit_name'); // Name of the role/unit
            $table->boolean('is_head_role')->default(false); // True if only one user allowed
            $table->unsignedInteger('role_level')->default(0); // Optional for sorting/visual hierarchy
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
        Schema::dropIfExists('org_units');
    }
};
