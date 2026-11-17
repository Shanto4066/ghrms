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
        Schema::table('emp_healths', function (Blueprint $table) {
            $table->string('cm_bn')->nullable()->after('cm');
            $table->string('feet_bn')->nullable()->after('feet');
            $table->string('inchi_bn')->nullable()->after('inchi');
            $table->string('distinguish_mark_bn')->nullable()->after('distinguish_mark');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('emp_healths', function (Blueprint $table) {
            $table->dropColumn('cm_bn');
            $table->dropColumn('feet_bn');
            $table->dropColumn('inchi_bn');
            $table->dropColumn('distinguish_mark_bn');
        });
    }
};
