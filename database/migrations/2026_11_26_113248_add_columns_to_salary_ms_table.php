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
        Schema::table('salary_ms', function (Blueprint $table) {
            $table->string('emp_code')->nullable()->after('emp_mid');
            $table->string('full_name')->nullable()->after('emp_code');
            $table->unsignedInteger('designation_id')->nullable()->after('full_name');
            
            $table->foreign('designation_id')->references('id')->on('designations')->onDelete('set null');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salary_ms', function (Blueprint $table) {
            $table->dropForeign(['designation_id']);
            $table->dropColumn(['emp_code', 'full_name', 'designation_id']);
        });
    }
};
