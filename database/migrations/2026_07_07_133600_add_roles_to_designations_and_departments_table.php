<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaultRoles = json_encode(config('hr_access.default_roles', [1, 2, 6, 7, 10]));

        Schema::table('designations', function (Blueprint $table) {
            $table->json('roles')->nullable()->after('desig_status');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->json('roles')->nullable()->after('depart_status');
        });

        DB::table('designations')->update(['roles' => $defaultRoles]);
        DB::table('departments')->update(['roles' => $defaultRoles]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('designations', function (Blueprint $table) {
            $table->dropColumn('roles');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn('roles');
        });
    }
};
