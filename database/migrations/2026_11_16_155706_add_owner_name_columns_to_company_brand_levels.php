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
        Schema::table('company_brand_levels', function (Blueprint $table) {
            $table->string('brand_owner_name')->nullable()->after('brand_name_bn');
            $table->string('brand_owner_name_bn')->nullable()->after('brand_owner_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_brand_levels', function (Blueprint $table) {
            $table->dropColumn(['brand_owner_name', 'brand_owner_name_bn']);
        });
    }
};
