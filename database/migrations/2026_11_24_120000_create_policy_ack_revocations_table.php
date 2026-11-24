<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Audit trail of revoked acceptances. The live row is deleted from
     * policy_acknowledgements so the employee must accept again; a copy lands here.
     */
    public function up()
    {
        Schema::create('policy_ack_revocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('policy_id');
            $table->unsignedInteger('emp_id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('method', 10);
            $table->unsignedInteger('acknowledged_by')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->string('remarks', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->unsignedInteger('revoked_by')->nullable();
            $table->timestamp('revoked_at');
            $table->string('revoke_scope', 10)->default('Single')->comment('Single or All');
            $table->timestamps();

            $table->index(['policy_id', 'emp_id']);
            $table->foreign('policy_id')->references('id')->on('policies')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('policy_ack_revocations');
    }
};
