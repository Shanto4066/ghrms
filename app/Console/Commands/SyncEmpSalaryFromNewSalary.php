<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SyncEmpSalaryFromNewSalary extends Command
{
    protected $signature = 'salary:sync-from-new
        {--effective-from=2025-07-01 : effective_from date for salary_ms}
        {--entry-type=Initial : entry_type for salary_ms}
        {--created-by=1 : user id for salary_ms.created_by}
        {--dry-run : Preview only, no DB changes}';

    protected $description = 'Update emps.gross_salary from emp_new_salary by machine_id and insert/backfill salary_ms (emp_mid, gross_salary, effective_from, entry_type, status, created_by)';

    public function handle(): int
    {
        $effectiveFrom = $this->option('effective-from');
        $entryType = $this->option('entry-type');
        $createdBy = (int) $this->option('created-by');
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN - No changes will be made.');
        }

        if (!Schema::hasTable('emp_new_salary')) {
            $this->error('Table emp_new_salary does not exist.');
            return 1;
        }

        $rows = DB::table('emp_new_salary')->select('machine_id', 'salary')->get();
        if ($rows->isEmpty()) {
            $this->info('No rows in emp_new_salary.');
            return 0;
        }

        $updated = 0;
        $inserted = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($rows as $row) {
            $emp = DB::table('emps')->where('machine_id', $row->machine_id)->first();
            if (!$emp) {
                $skipped++;
                $this->line("  Skip: no emps for machine_id={$row->machine_id}");
                continue;
            }

            if (!$dryRun) {
                try {
                    DB::table('emps')->where('id', $emp->id)->update(['gross_salary' => $row->salary]);
                    $updated++;
                } catch (\Throwable $e) {
                    $errors++;
                    $this->error("  Update emps failed machine_id={$row->machine_id}: " . $e->getMessage());
                    continue;
                }
            } else {
                $updated++;
            }

            $salaryMsData = [
                'emp_mid' => $emp->id,
                'gross_salary' => $row->salary,
                'effective_from' => $effectiveFrom,
                'entry_type' => $entryType,
                'status' => '1',
                'created_by' => $createdBy,
                'updated_by' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('salary_ms', 'full_name')) {
                $salaryMsData['full_name'] = $emp->full_name ?? '';
            }

            if (!$dryRun) {
                try {
                    DB::table('salary_ms')->insert($salaryMsData);
                    $inserted++;
                } catch (\Throwable $e) {
                    $errors++;
                    $this->error("  Insert salary_ms failed emp_mid={$emp->id}: " . $e->getMessage());
                }
            } else {
                $inserted++;
            }
        }

        $this->info("Done. emps updated: {$updated}, salary_ms inserted: {$inserted}, skipped (no emp): {$skipped}, errors: {$errors}");
        return $errors > 0 ? 1 : 0;
    }
}
