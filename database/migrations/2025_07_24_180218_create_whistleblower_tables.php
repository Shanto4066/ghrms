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
        Schema::create('whistleblower_threads', function (Blueprint $table) {
            $table->id();
            // $table->unsignedInteger('sender_id'); // removed for anonymity
            $table->unsignedInteger('recipient_id'); // user id
            $table->foreignId('category_id')->constrained('thread_categories')->onDelete('cascade');
            $table->text('subject'); // encrypted if needed
            $table->string('status')->default('open');
            $table->string('sender_token', 64)->nullable()->unique(); // for anonymous access
            $table->timestamps();

            // $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade'); // removed
            $table->foreign('recipient_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('whistleblower_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thread_id')->constrained('whistleblower_threads')->onDelete('cascade');
            // $table->unsignedInteger('sender_id'); // removed for anonymity
            $table->text('message'); // encrypted if needed
            $table->text('attachment_path')->nullable(); // encrypted if needed
            $table->boolean('seen_status')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            // $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade'); // removed
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whistleblower_messages');
        Schema::dropIfExists('whistleblower_threads');
    }
};
