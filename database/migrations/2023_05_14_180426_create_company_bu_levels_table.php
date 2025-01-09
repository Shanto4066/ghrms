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
        Schema::create('company_bu_levels', function (Blueprint $table) {
            $table->increments('id');
            $table->string('bu_name')->unique();
            $table->string('bu_code')->unique();
            $table->string('bu_business_type')->nullable();
            $table->date('bu_establishment')->nullable();
            $table->string('bu_phone')->nullable();
            $table->string('bu_email')->nullable();
            $table->string('bu_contact_name')->nullable();
            $table->string('bu_contact_designation')->nullable();
            $table->string('bu_contact_mobile')->nullable();
            $table->string('bu_contact_email')->nullable();
            $table->string('bu_full_address')->nullable();
            $table->string('bu_logo_path')->nullable();
            $table->integer('bu_multi_org');
            $table->string('created_by');
            $table->string('updated_by');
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
        Schema::dropIfExists('company_bu_levels');
    }
};
