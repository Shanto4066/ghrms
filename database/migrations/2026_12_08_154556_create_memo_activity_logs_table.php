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
        Schema::create('memo_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('memo_id');
            $table->unsignedInteger('actor_id')->nullable(); // null = System
            // $table->string('actor_name')->nullable(); // Snapshot e.g. "Head of HR", "System"
            $table->string('action', 50); // created_draft, submitted, returned, approved, issued, withdrawn, reminded, paper_acknowledged
            $table->string('description')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['memo_id', 'created_at']);

            $table->foreign('memo_id')->references('id')->on('memos')->onDelete('cascade');
            $table->foreign('actor_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('memo_activity_logs');
    }
};
