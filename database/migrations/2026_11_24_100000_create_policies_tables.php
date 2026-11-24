<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Policy & Advisory documents and per-employee acknowledgements.
     */
    public function up()
    {
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Policy', 'Advisory'])->default('Advisory');
            $table->string('title');
            $table->string('org_name')->default('GALAXY BANGLADESH');
            $table->string('issuing_department')->default('Information Technology Department');
            $table->string('version', 30)->default('1.0');
            $table->date('effective_date')->nullable();
            $table->longText('intro')->nullable()->comment('Rich text shown under the title bar');
            $table->string('rules_heading')->default('Key Security Rule');
            $table->longText('rules')->nullable()->comment('Rich text numbered list; each top-level item is one table row');
            $table->text('ack_text')->nullable()->comment('Acknowledgment statement the employee confirms');
            $table->string('authorizer_heading')->default('AUTHORIZED BY IT DEPARTMENT');
            $table->string('authorizer_label')->default('IT Personnel Name');
            $table->string('office_copy_label')->default('IT DEPARTMENT COPY');
            $table->string('staff_copy_note')->nullable();
            $table->string('office_copy_note')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->enum('status', ['Draft', 'Published', 'Archived'])->default('Draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('policy_acknowledgements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('policy_id');
            $table->unsignedInteger('emp_id');
            $table->unsignedInteger('user_id')->nullable()->comment('Login used when the employee accepted');
            $table->enum('method', ['Self', 'Manual'])->default('Self');
            $table->unsignedInteger('acknowledged_by')->nullable()->comment('Admin user id for manual acceptance');
            $table->timestamp('acknowledged_at');
            $table->string('remarks', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();

            $table->unique(['policy_id', 'emp_id']);
            $table->index('emp_id');
            $table->foreign('policy_id')->references('id')->on('policies')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('policy_acknowledgements');
        Schema::dropIfExists('policies');
    }
};
