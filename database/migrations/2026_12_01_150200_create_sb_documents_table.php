<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Employee documents shown in the service book. They belong to the employee,
     * not to a single book, so every book of the employee shares them.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sb_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('emp_id');
            $table->string('doc_type', 40)->comment('Appointment letter, Joining report, NID copy, Photograph, Academic certificates, Nominee form, Confirmation letter');
            $table->string('file_path')->comment('Path on the private disk');
            $table->string('file_name')->comment('Original file name');
            $table->string('mime', 100)->nullable();
            $table->unsignedInteger('size')->nullable()->comment('Bytes');
            $table->unsignedInteger('uploaded_by')->nullable();
            $table->timestamps();

            $table->index(['emp_id', 'doc_type']);

            $table->foreign('emp_id')->references('id')->on('emps');
            $table->foreign('uploaded_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sb_documents');
    }
};
