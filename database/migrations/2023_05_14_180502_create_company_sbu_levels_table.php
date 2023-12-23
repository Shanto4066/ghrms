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
        Schema::create('company_sbu_levels', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('bu_id')->unsigned();
            $table->string('sbu_name')->unique();
            $table->string('sbu_code')->unique();
            $table->string('sbu_business_type')->nullable();
            $table->date('sbu_establishment')->nullable();
            $table->string('sbu_phone')->nullable();
            $table->string('sbu_email')->nullable();
            $table->string('sbu_contact_name')->nullable();
            $table->string('sbu_contact_designation')->nullable();
            $table->string('sbu_contact_mobile')->nullable();
            $table->string('sbu_contact_email')->nullable();
            $table->string('sbu_full_address')->nullable();
            $table->string('sbu_logo_path')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('bu_id')->references('id')->on('company_bu_levels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_sbu_levels');
    }
};
