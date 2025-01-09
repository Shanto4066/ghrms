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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('branch_name')->nullable();
            $table->string('branch_phone')->nullable();
            $table->string('branch_email')->nullable();
            $table->string('branch_contact_name')->nullable();
            $table->string('branch_contact_designation')->nullable();
            $table->string('branch_contact_phone')->nullable();
            $table->string('branch_contact_email')->nullable();
            $table->string('branch_address')->nullable();
            $table->string('division')->nullable();
            $table->string('branch_district')->nullable();
            $table->string('branch_post_code')->nullable();
            $table->string('branch_post_country')->nullable();
            $table->boolean('status')->default(1);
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
        Schema::dropIfExists('branches');
    }
};
