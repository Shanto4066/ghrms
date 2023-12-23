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
        Schema::create('brand_levels', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sbu_id')->unsigned();
            $table->string('brand_name')->unique();
            $table->string('brand_code')->unique();
            $table->string('brand_business_type')->nullable();
            $table->date('brand_establishment')->nullable();
            $table->string('brand_phone')->nullable();
            $table->string('brand_email')->nullable();
            $table->string('brand_contact_name')->nullable();
            $table->string('brand_contact_designation')->nullable();
            $table->string('brand_contact_mobile')->nullable();
            $table->string('brand_contact_email')->nullable();
            $table->string('brand_full_address')->nullable();
            $table->string('brand_logo_path')->nullable();
            $table->timestamps();
            $table->foreign('sbu_id')->references('id')->on('sbu_levels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brand__levels');
    }
};
