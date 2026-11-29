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
        Schema::table('emp_trainings', function (Blueprint $table) {
            $table->string('institute_name_bn')->nullable()->after('institute_name');
            $table->string('location_bn')->nullable()->after('location');
            $table->string('effectiveness_bn')->nullable()->after('effectiveness');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('emp_trainings', function (Blueprint $table) {
            $table->dropColumn([
                'institute_name_bn',
                'location_bn',
                'effectiveness_bn',
            ]);
        });
    }
};
