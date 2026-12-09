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
        Schema::create('memos', function (Blueprint $table) {
            $table->id();
            $table->string('memo_no', 50)->nullable()->unique(); // Assigned on approval, e.g. GBG/HR/MEMO/2026/0147
            $table->date('memo_date');
            $table->unsignedBigInteger('memo_type_id');
            $table->unsignedBigInteger('memo_template_id')->nullable();

            // Audience / Filters (memoList.blade.php)
            $table->string('audience_type', 30); // individual, department, company, all_employees
            // $table->unsignedInteger('sbu_id')->nullable(); // null = Group-wide
            $table->unsignedInteger('department_id')->nullable(); // null = All departments
            $table->string('addressed_to_label')->nullable(); // Cached display e.g. "All employees", "Kamrul Islam · GBX112"
            $table->string('cc_text')->nullable();

            // Content
            $table->string('subject');
            $table->longText('body');

            // Options (memoNew.blade.php)
            $table->boolean('require_acknowledgement')->default(true);
            $table->boolean('is_confidential')->default(false);
            $table->boolean('notify_portal_email')->default(true);
            $table->boolean('post_to_service_book')->default(false);
            $table->date('reply_due_date')->nullable(); // For Show Cause

            // Workflow & Cached Progress Counts (for fast DataTable rendering)
            $table->string('status', 30)->default('draft'); // draft, pending_approval, issued, acknowledged, withdrawn
            // $table->unsignedInteger('total_recipients')->default(0);
            // $table->unsignedInteger('opened_count')->default(0);
            // $table->unsignedInteger('acknowledged_count')->default(0);

            // Approval & Audit Trail
            $table->unsignedInteger('prepared_by')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedInteger('reviewed_by')->nullable(); // Optional Line Manager review (Show Cause)
            $table->timestamp('reviewed_at')->nullable();
            $table->unsignedInteger('approved_by')->nullable(); // Head of HR
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('issued_at')->nullable();
            $table->unsignedInteger('withdrawn_by')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->string('withdraw_reason')->nullable();

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'memo_date']);
            $table->index(['department_id', 'memo_type_id']);

            $table->foreign('memo_type_id')->references('id')->on('memo_types')->onDelete('restrict');
            $table->foreign('memo_template_id')->references('id')->on('memo_templates')->onDelete('set null');
            // $table->foreign('sbu_id')->references('id')->on('company_sbu_levels')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('prepared_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('reviewed_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('withdrawn_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('memos');
    }
};
