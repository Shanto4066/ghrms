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
        Schema::table('company_bu_levels', function (Blueprint $table) {
            $table->string('status')->default('Active')->after('bu_multi_org');
        });
        Schema::table('company_sbu_levels', function (Blueprint $table) {
            $table->string('status')->default('Active')->after('sbu_multi_org');
        });
        Schema::table('company_brand_levels', function (Blueprint $table) {
            $table->string('status')->default('Active')->after('brand_logo_path');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_bu_levels', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('company_sbu_levels', function (Blueprint $table) {
            $table->dropColumn('status');
        });
        Schema::table('company_brand_levels', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
