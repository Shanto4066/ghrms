<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Timeline entries of a service book. Entries are never edited: a correction is a new
     * row pointing at the original through corrects_entry_id.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sb_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sb_book_id');
            $table->string('event_type', 20)->comment('Book, Joining, Confirmation, Transfer, Promotion, Increment, Leave, Training, Award, Disciplinary');
            $table->date('event_date');
            $table->string('title');
            $table->string('from_text')->nullable();
            $table->string('to_text')->nullable();
            $table->json('payload')->nullable()->comment('Type specific fields, e.g. leave_to, provider, new_basic');
            $table->text('remarks')->nullable();

            $table->string('source', 20)->default('Manual')->comment('Manual, Correction, PIM, Transfer, Payroll, Leave, Training, Confirmation, System');
            $table->string('source_key', 80)->nullable()->unique()->comment('e.g. salary_ms:842, stops the same record being synced twice');
            $table->unsignedBigInteger('corrects_entry_id')->nullable();

            $table->unsignedInteger('created_by')->nullable()->comment('Null = created by the system');
            $table->unsignedInteger('verified_by')->nullable()->comment('Must differ from created_by');
            $table->timestamp('verified_at')->nullable()->comment('Null = pending verification');
            $table->timestamps();

            $table->index(['sb_book_id', 'event_date']);
            $table->index('event_type');
            $table->index('verified_at');

            $table->foreign('sb_book_id')->references('id')->on('sb_books');
            $table->foreign('corrects_entry_id')->references('id')->on('sb_entries');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('verified_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sb_entries');
    }
};
