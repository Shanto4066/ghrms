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
        Schema::create('salary_process_m', function (Blueprint $table) {
            $table->increments('id')->unsigned();
            $table->enum('process_type', ['Salary', 'Bonus'])->index();
            $table->enum('bonus_type', ['Eid al-Fitr', 'Eid al-Adha','Special','Incentive'])->nullable();
            $table->date('process_date')->index();
            $table->enum('company_type', ['BU', 'SBU', 'BO']);
            $table->unsignedInteger('company_id');
            $table->enum('status', ['Proccesed', 'Approved','Rejected'])->default('Proccesed')->index();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();


            //unique index
            $table->unique(['process_type', 'bonus_type', 'process_date', 'company_type', 'company_id'],'unique_process_m');

            //compossite index
            $table->index(['company_type', 'company_id']);
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('salary_process_m_s');
    }
};
