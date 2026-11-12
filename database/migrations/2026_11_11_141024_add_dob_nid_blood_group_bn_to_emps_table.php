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
            $table->string('dob_bn')->nullable()->after('dob');
            $table->string('nid_bn')->nullable()->after('nid');
            $table->string('blood_group_bn')->nullable()->after('blood_group');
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
            $table->dropColumn(['dob_bn', 'nid_bn', 'blood_group_bn']);
        });
    }
};
