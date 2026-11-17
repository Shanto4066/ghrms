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
        Schema::table('emps', function (Blueprint $table) {
            $table->string('full_name_bn')->nullable()->after('full_name');
            $table->string('father_name_bn')->nullable()->after('father_name');
            $table->string('mother_name_bn')->nullable()->after('mother_name');
            $table->string('spouse_name_bn')->nullable()->after('spouse_name');
            $table->text('present_address_bn')->nullable()->after('present_address');
            $table->text('permanent_address_bn')->nullable()->after('permanent_address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('emps', function (Blueprint $table) {
            $table->dropColumn([
                'full_name_bn',
                'father_name_bn',
                'mother_name_bn',
                'spouse_name_bn',
                'present_address_bn',
                'permanent_address_bn'
            ]);
        });
    }
};
