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
        Schema::create('emp_healths', function (Blueprint $table) {
            $table->id();
            $table->integer('emp_mid')->unsigned();
            $table->tinyText('long_sickleave')->nullable()->comment('Yes/No');
            $table->string('cm')->nullable();
            $table->string('feet')->nullable();
            $table->string('inchi')->nullable();
            $table->string('physical_disability')->nullable()->comment('Yes/No');
            $table->string('distinguish_mark')->nullable();
            $table->string('skin_color')->nullable();
            $table->date('last_illness_date')->nullable();
            $table->string('major_illness_name')->nullable();
            $table->string('nature_of_illness')->nullable();
            $table->string('subjects_of_interest')->nullable();
            $table->tinyText('play_games')->nullable()->comment('Yes/No');
            $table->string('belong_to_club')->nullable();
            $table->string('course_of_study')->nullable();
            $table->string('college_games')->nullable();
            $table->string('own_home')->nullable();
            $table->string('colleage_reponsibily')->nullable();
            $table->tinyText('own_car')->nullable()->comment('Yes/No');
            $table->string('licence_number')->nullable();
            $table->string('created_by');
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('emp_mid')->references('id')->on('emps')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_healths');
    }
};
