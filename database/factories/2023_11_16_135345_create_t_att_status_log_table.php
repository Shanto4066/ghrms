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
        Schema::create('t_att_status_log', function (Blueprint $table) {
            $table->id();
            $table->date('att_date');
            $table->integer('machine_id');
            $table->string('intime');
            $table->string('outtime');
            $table->string('status',15)->comment('Present,Absent,Late,Late Absent,Late Approved,Leave');
            $table->integer('emp_mid');
            $table->string('late_reason')->nullable();
            $table->string('approval_note')->nullable();
            $table->string('src',15)->nullable();
            $table->integer('shift_id');
            $table->integer('approver_id')->nullable();
            $table->string('created_by');
            $table->string('updated_by')->nullable();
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
        Schema::dropIfExists('t_att_status_log');
    }
};
