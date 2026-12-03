<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->date('effective_date')->nullable()->after('opened_on')
                ->comment('Start date from which records are populated in this book');
            $table->date('max_used_date')->nullable()->after('closed_on')
                ->comment('Latest record date used in this book at the time of closing');

            $table->index('effective_date');
        });

        // Backfill effective_date for existing first-volume books from emps.doj (fallback: opened_on)
        DB::statement("
            UPDATE sb_books AS sb
            LEFT JOIN emps AS e ON e.id = sb.emp_id
            SET sb.effective_date = COALESCE(e.doj, sb.opened_on)
            WHERE sb.seq = 1 AND sb.effective_date IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sb_books', function (Blueprint $table) {
            $table->dropIndex(['effective_date']);
            $table->dropColumn(['effective_date', 'max_used_date']);
        });
    }
};
