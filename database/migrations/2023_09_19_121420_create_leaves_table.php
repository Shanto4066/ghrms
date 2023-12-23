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
        Schema::create('leaves', function (Blueprint $table) {
            $table->bigIncrements('id')->unsigned();
            $table->bigInteger('emp_mid')->unsigned()->nullable();
            $table->integer('type')->comment('1=single,2=multi,3=half')->nullable();
            $table->integer('leave_type_id')->comment('leave type id')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->double('days_count',10, 2)->nullable();
            $table->longText('reason')->nullable();
            $table->longText('leave_address')->nullable();
            $table->longText('remarks')->nullable();
            $table->integer('status')->comment(' 1=Applied,2=Request For Revised,3=Recommended,4=Approved,5=Rejected,6=Cancel,7=acknowledgment,8=Revised')->nullable();
            $table->bigInteger('backup_person')->unsigned()->nullable();
            $table->string('is_backup_person_accepted')->comment('YES,NO')->nullable();
            $table->string('quarter_declaration')->comment('1st Half or 2nd Half')->nullable();
            $table->bigInteger('approver')->unsigned()->nullable();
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
        Schema::dropIfExists('leaves');
    }
};
