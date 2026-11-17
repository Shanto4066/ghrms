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
            $table->string('bu_owner_name')->nullable()->after('bu_name_bn');
            $table->string('bu_owner_name_bn')->nullable()->after('bu_owner_name');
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
            $table->dropColumn(['bu_owner_name', 'bu_owner_name_bn']);
        });
    }
};
