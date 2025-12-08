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
        Schema::create('phone_exts', function (Blueprint $table) {
            $table->id();
            $table->string('type')->comment('T&T, IP Phone, Extension, etc.');
            $table->integer('number')->unique();
            $table->string('number_type')->nullable()->comment('company, individual');
            $table->string('company_type')->nullable()->comment('BU, SBU, Brand');
            $table->string('subscription_company')->nullable();
            $table->string('individual_person_name')->nullable();
            $table->string('allocation_company_type')->nullable()->comment('BU, SBU, Brand');
            $table->string('allocation_company')->nullable();
            $table->boolean('under_pabx')->default(false)->comment('1= under PABX, 0= direct');
            $table->string('under_pabx_details')->nullable()->comment('If it is under a PABX, specify which one');
            $table->date('subscription_date')->nullable()->comment('Date of subscription');
            $table->string('location')->nullable()->comment('Location of the phone or extension');
            $table->string('note')->nullalbe();
            $table->enum('status', ['Active', 'Surrender','Deactive'])->default('Active')->comment('Status of the phone extension');
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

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
        Schema::dropIfExists('phone_exts');
    }
};
