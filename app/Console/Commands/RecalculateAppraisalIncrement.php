<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalculateAppraisalIncrement extends Command
{
    protected $signature = 'appraisal:recalculate-increment
        {--year=2026 : Appraisal year to recalculate}
        {--dry-run : Preview only, no DB changes}';

    protected $description = 'Recalculate emp_appraisal_scores.incremented_amount from current emps.gross_salary and saved total_score';

    public function handle(): int
    {
        $year = (string) $this->option('year');
        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN - No changes will be made.');
        }

        $records = DB::table('emp_appraisal_scores as eas')
            ->join('emps as e', 'eas.emp_mid', '=', 'e.id')
            ->where('eas.year', $year)
            ->whereNotNull('eas.incremented_amount')
            ->select(
                'eas.id',
                'eas.emp_mid',
                'e.emp_code',
                'e.full_name',
                'e.gross_salary',
                'eas.total_score',
                'eas.incremented_amount'
            )
            ->orderBy('e.emp_code')
            ->get();

        if ($records->isEmpty()) {
            $this->info("No appraisal records found for year={$year} with incremented_amount set.");
            return 0;
        }

        $updated = 0;
        $unchanged = 0;
        $skipped = 0;
        $errors = 0;

        $rows = [];

        foreach ($records as $record) {
            if ($record->total_score === null) {
                $skipped++;
                $this->line("  Skip: emp_code={$record->emp_code} — total_score is null");
                continue;
            }

            if (!$record->gross_salary || (float) $record->gross_salary <= 0) {
                $skipped++;
                $this->line("  Skip: emp_code={$record->emp_code} — gross_salary missing or zero");
                continue;
            }

            $percent = $this->incrementPercent((float) $record->total_score);
            $newAmount = round(((float) $record->gross_salary * $percent) / 100, 2);
            $oldAmount = round((float) $record->incremented_amount, 2);

            $rows[] = [
                $record->emp_code,
                $record->full_name,
                number_format((float) $record->gross_salary, 2),
                number_format((float) $record->total_score, 2),
                $percent . '%',
                number_format($oldAmount, 2),
                number_format($newAmount, 2),
            ];

            if ($oldAmount === $newAmount) {
                $unchanged++;
                continue;
            }

            if ($dryRun) {
                $updated++;
                continue;
            }

            try {
                DB::table('emp_appraisal_scores')
                    ->where('id', $record->id)
                    ->update([
                        'incremented_amount' => $newAmount,
                        'updated_at' => now(),
                    ]);
                $updated++;
            } catch (\Throwable $e) {
                $errors++;
                $this->error("  Update failed emp_code={$record->emp_code}: " . $e->getMessage());
            }
        }

        $this->table(
            ['Emp Code', 'Name', 'Gross Salary', 'Total Score', 'Inc %', 'Old Amount', 'New Amount'],
            $rows
        );

        $this->info("Done. updated: {$updated}, unchanged: {$unchanged}, skipped: {$skipped}, errors: {$errors}");

        return $errors > 0 ? 1 : 0;
    }

    private function incrementPercent(float $totalScore): int
    {
        if ($totalScore >= 90) {
            return 20;
        }

        if ($totalScore >= 70) {
            return 15;
        }

        if ($totalScore >= 50) {
            return 10;
        }

        if ($totalScore >= 30) {
            return 5;
        }

        return 3;
    }
}
