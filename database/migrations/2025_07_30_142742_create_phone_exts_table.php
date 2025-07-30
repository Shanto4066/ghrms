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
            $table->integer('number');
            $table->string('subscription_company')->nullable();
            $table->string('allocated_company')->nullable();
            $table->boolean('pabx')->default(false)->comment('Is it a PABX phone?');
            $table->string('under_pabx_details')->nullable()->comment('If it is under a PABX, specify which one');
            $table->string('location')->comment('Location of the phone or extension');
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
