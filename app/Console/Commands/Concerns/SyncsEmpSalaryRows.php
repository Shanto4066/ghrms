<?php

namespace App\Console\Commands\Concerns;

use Illuminate\Support\Facades\DB;

trait SyncsEmpSalaryRows
{
    /**
     * @param array<int, array{EMP_CODE: string, SALARY: int|float}> $rows
     */
    protected function syncEmpSalaryRows(array $rows, bool $dryRun, string $effectiveFrom, string $entryType, int $createdBy): int
    {
        $updated = 0;
        $unchanged = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($rows as $row) {
            $empCode = trim($row['EMP_CODE'] ?? '');
            $salary = $row['SALARY'] ?? null;

            if ($empCode === '' || $salary === null) {
                $skipped++;
                continue;
            }

            $emp = DB::table('emps')->where('emp_code', $empCode)->first();
            if (!$emp) {
                $skipped++;
                continue;
            }

            if ((int) $emp->gross_salary === (int) $salary) {
                $unchanged++;
                continue;
            }

            if (!$dryRun) {
                try {
                    DB::table('emps')->where('id', $emp->id)->update(['gross_salary' => $salary]);

                    DB::table('salary_ms')->insert([
                        'emp_mid' => $emp->id,
                        'full_name' => $emp->full_name ?? '',
                        'gross_salary' => $salary,
                        'effective_from' => $effectiveFrom,
                        'entry_type' => $entryType,
                        'status' => '1',
                        'created_by' => $createdBy,
                        'updated_by' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (\Throwable $e) {
                    $errors++;
                    $this->error("  emp_code={$empCode}: " . $e->getMessage());
                    continue;
                }
            }

            $updated++;
            $this->line("  {$empCode}: {$emp->gross_salary} -> {$salary}");
        }

        $this->info("Done. Updated: {$updated}, Unchanged: {$unchanged}, Skipped (no match): {$skipped}, Errors: {$errors}");

        return $errors > 0 ? 1 : 0;
    }
}
