<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds a "domain_owner" (Galaxy / Principal) to domains.
     * Defaults to "Galaxy", so existing live rows are filled with Galaxy.
     */
    public function up()
    {
        if (! Schema::hasColumn('domains', 'domain_owner')) {
            Schema::table('domains', function (Blueprint $table) {
                $table->string('domain_owner', 20)->default('Galaxy')->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (Schema::hasColumn('domains', 'domain_owner')) {
            Schema::table('domains', function (Blueprint $table) {
                $table->dropColumn('domain_owner');
            });
        }
    }
};
