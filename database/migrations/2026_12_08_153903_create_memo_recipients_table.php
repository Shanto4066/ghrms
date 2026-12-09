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
        Schema::create('memo_recipients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('memo_id');
            $table->unsignedInteger('emp_mid');

            // Snapshot of employee's company/dept at issue time
            // $table->unsignedInteger('sbu_id')->nullable();
            // $table->unsignedInteger('department_id')->nullable();

            // Optional per-recipient rendered text (if placeholders like {employee_name} are resolved at issue time)
            // $table->string('rendered_subject')->nullable();
            // $table->longText('rendered_body')->nullable();

            // Delivery & Acknowledgement Tracking
            $table->string('status', 30)->default('pending'); // pending, not_opened, opened, acknowledged, paper_copy
            $table->string('delivery_channel', 30)->default('portal'); // portal, email, portal_and_email, paper
            $table->timestamp('delivered_at')->nullable();
            // $table->timestamp('opened_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->string('acknowledgement_type', 20)->nullable(); // portal, paper_copy
            // $table->unsignedInteger('paper_marked_by')->nullable();

            // Written reply (for Show Cause)
            $table->text('reply_text')->nullable();
            $table->timestamp('replied_at')->nullable();

            // Optional Service Book link (if post_to_service_book = true)
            // $table->unsignedBigInteger('sb_entry_id')->nullable();

            $table->timestamps();

            $table->unique(['memo_id', 'emp_mid']);
            $table->index(['emp_mid', 'status']); // Supports "My memos"

            $table->foreign('memo_id')->references('id')->on('memos')->onDelete('cascade');
            $table->foreign('emp_mid')->references('id')->on('emps')->onDelete('restrict');
            // $table->foreign('sbu_id')->references('id')->on('company_sbu_levels')->onDelete('set null');
            // $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            // $table->foreign('paper_marked_by')->references('id')->on('users')->onDelete('set null');
            // $table->foreign('sb_entry_id')->references('id')->on('sb_entries')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('memo_recipients');
    }
};
