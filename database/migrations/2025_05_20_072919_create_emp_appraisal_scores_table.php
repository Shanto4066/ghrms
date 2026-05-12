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
        Schema::create('emp_appraisal_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('emp_mid');
            $table->string('year', 10);
            $table->integer('score_a1')->default(0);
            $table->integer('score_a2')->default(0);
            $table->integer('score_a3')->default(0);
            $table->integer('score_a4')->default(0);
            $table->integer('score_a5')->default(0);
            $table->integer('score_b1')->default(0);
            $table->integer('score_b2')->default(0);
            $table->integer('score_b3')->default(0);
            $table->integer('score_c1')->default(0);
            $table->integer('score_c2')->default(0);
            $table->integer('score_c3')->default(0);
            $table->integer('score_c4')->default(0);
            $table->integer('score_d1')->default(0);
            $table->integer('score_d2')->default(0);
            $table->integer('score_d3')->default(0);
            $table->integer('score_d4')->default(0);
            $table->integer('score_d5')->default(0);
            $table->boolean('promotionCheckbox')->default(false);
            $table->boolean('HoBupromotionCheckbox')->default(false);
            $table->string('lm_recomended_designation')->nullable();
            $table->text('hr_recommendation')->nullable();
            $table->integer('HR_promotionCheckbox')->nullable();
            $table->text('remarks')->nullable();
            $table->text('lm_recommendation')->nullable();
            $table->decimal('incremented_amount', 9, 2)->nullable();
            $table->text('hobu_recommendation')->nullable();
            $table->decimal('lm_salary_increment', 9, 2)->nullable();
            $table->decimal('hr_salary_increment', 9, 2)->nullable();
            $table->decimal('hobu_salary_increment', 9, 2)->nullable();

            $table->boolean('lm_succession_planing_pool')->default(false);
            $table->boolean('lm_hipo')->default(false);
            $table->boolean('lm_training_recommended')->default(false);
            $table->text('lm_training_name')->nullable();

            $table->string('hobu_recomended_designation')->nullable();
            $table->boolean('hobu_succession_planing_pool')->default(false);
            $table->boolean('hobu_hipo')->default(false);
            $table->boolean('hobu_training_recommended')->default(false);

            $table->string('hr_recomended_designation')->nullable();
            $table->string('approved_designation_name')->nullable();
            $table->boolean('hr_succession_planing_pool')->default(false);
            $table->boolean('hr_hipo')->default(false);
            $table->boolean('hr_training_recommended')->default(false);

            $table->decimal('approved_increment', 9, 2)->nullable();
            $table->text('final_note')->nullable();
            $table->text('emp_note')->nullable();
            $table->integer('approved_designation')->nullable();

            $table->boolean('incomplete_kpi_agreed')->default(false);
            $table->boolean('approved_succession_planing_pool')->default(false);
            $table->boolean('approved_hipo')->default(false);
            $table->boolean('approve_training_recommended')->default(false);
            $table->boolean('status')->default(false);
            $table->boolean('lm_status')->default(false);
            $table->boolean('hobu_status')->default(false);
            $table->boolean('hr_status')->default(false);


            $table->decimal('cof_salary_increment', 9, 2)->nullable();
            $table->text('cof_recommendation')->nullable();
            $table->integer('cof_promotionCheckbox')->nullable();
            $table->boolean('cof_succession_planing_pool')->default(false);
            $table->boolean('cof_hipo')->default(false);
            $table->boolean('cof_training_recommended')->default(false);
            $table->string('cof_recomended_designation')->nullable();
            $table->boolean('cof_status')->default(false);

            $table->decimal('core_score', 5, 2)->default(0);
            $table->decimal('kpi_score', 5, 2)->default(0);
            $table->decimal('total_score', 5, 2)->default(0);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();

            // ALTER TABLE `emp_appraisal_scores` ADD `emp_note` TEXT NULL DEFAULT NULL AFTER `year`;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('emp_appraisal_scores');
    }
};
