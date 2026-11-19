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
        // 1. BU Level
        Schema::table('company_bu_levels', function (Blueprint $table) {
            $table->text('bu_full_address_bn')->nullable()->after('bu_full_address');
        });
        // 2. SBU Level
        Schema::table('company_sbu_levels', function (Blueprint $table) {
            $table->text('sbu_full_address_bn')->nullable()->after('sbu_full_address');
        });
        // 3. Brand/BO Level
        Schema::table('company_brand_levels', function (Blueprint $table) {
            $table->text('brand_full_address_bn')->nullable()->after('brand_full_address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // 1. BU Level
        Schema::table('company_bu_levels', function (Blueprint $table) {
            $table->dropColumn('bu_full_address_bn');
        });
        // 2. SBU Level
        Schema::table('company_sbu_levels', function (Blueprint $table) {
            $table->dropColumn('sbu_full_address_bn');
        });
        // 3. Brand/BO Level
        Schema::table('company_brand_levels', function (Blueprint $table) {
            $table->dropColumn('brand_full_address_bn');
        });
    }
};
