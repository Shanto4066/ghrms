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
        Schema::table('company_sbu_levels', function (Blueprint $table) {
            $table->string('sbu_owner_name')->nullable()->after('sbu_name_bn');
            $table->string('sbu_owner_name_bn')->nullable()->after('sbu_owner_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_sbu_levels', function (Blueprint $table) {
            $table->dropColumn(['sbu_owner_name', 'sbu_owner_name_bn']);
        });
    }
};
