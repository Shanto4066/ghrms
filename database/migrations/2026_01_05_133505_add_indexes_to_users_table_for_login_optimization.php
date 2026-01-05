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
        // Add indexes for login optimization
        // These columns are used in login queries but don't have indexes
        if (Schema::hasColumn('users', 'official_mobile')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index('official_mobile', 'idx_users_official_mobile');
            });
        }

        if (Schema::hasColumn('users', 'personal_mobile')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index('personal_mobile', 'idx_users_personal_mobile');
            });
        }

        if (Schema::hasColumn('users', 'staff_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index('staff_id', 'idx_users_staff_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('users', 'official_mobile')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('idx_users_official_mobile');
            });
        }

        if (Schema::hasColumn('users', 'personal_mobile')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('idx_users_personal_mobile');
            });
        }

        if (Schema::hasColumn('users', 'staff_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('idx_users_staff_id');
            });
        }
    }
};
