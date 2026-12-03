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
        Schema::table('sb_books', function (Blueprint $table) {
            // A5 DOM-measured capacity cache
            $table->unsignedTinyInteger('capacity_pct_a5')->nullable()->after('closed_by');
            $table->string('capacity_section_a5', 20)->nullable()->after('capacity_pct_a5');
            $table->json('capacity_breakdown_a5')->nullable()->after('capacity_section_a5');
            $table->timestamp('capacity_measured_a5_at')->nullable()->after('capacity_breakdown_a5');

            // A4 DOM-measured capacity cache
            $table->unsignedTinyInteger('capacity_pct_a4')->nullable()->after('capacity_measured_a5_at');
            $table->string('capacity_section_a4', 20)->nullable()->after('capacity_pct_a4');
            $table->json('capacity_breakdown_a4')->nullable()->after('capacity_section_a4');
            $table->timestamp('capacity_measured_a4_at')->nullable()->after('capacity_breakdown_a4');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sb_books', function (Blueprint $table) {
            $table->dropColumn([
                'capacity_pct_a5',
                'capacity_section_a5',
                'capacity_breakdown_a5',
                'capacity_measured_a5_at',
                'capacity_pct_a4',
                'capacity_section_a4',
                'capacity_breakdown_a4',
                'capacity_measured_a4_at',
            ]);
        });
    }
};
