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
        Schema::create('email_assigns', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_mid');
            $table->string('email');
            $table->string('display_name');
            $table->date('assign_date');
            $table->integer('email_assigned_by');

            $table->boolean('work_status');
            $table->boolean('mobile');
            $table->boolean('web');
            $table->text('subscribe_all');

            $table->string('status')->default('Assigned');
            $table->string('use_as_office_email')->default('1');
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
        Schema::dropIfExists('email_assigns');
    }
};
