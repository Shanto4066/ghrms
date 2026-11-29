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
        Schema::table('emp_educations', function (Blueprint $table) {
            $table->string('degree_name_bn')->nullable()->after('degree_name');
            $table->string('major_bn')->nullable()->after('major');
            $table->string('institute_name_bn')->nullable()->after('institute_name');
            $table->string('board_bn')->nullable()->after('board');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('emp_educations', function (Blueprint $table) {
            $table->dropColumn([
                'degree_name_bn',
                'major_bn',
                'institute_name_bn',
                'board_bn',
            ]);
        });
    }
};
