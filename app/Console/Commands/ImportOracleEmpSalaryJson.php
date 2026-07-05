<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\SyncsEmpSalaryRows;
use Illuminate\Console\Command;

class ImportOracleEmpSalaryJson extends Command
{
    use SyncsEmpSalaryRows;

    protected $signature = 'salary:import-oracle-json
        {--path=docs/oracle-emp-salary.json : JSON file path (from salary:export-oracle-json), relative to project root}
        {--effective-from=2025-07-01 : effective_from date for salary_ms}
        {--entry-type=Oracle Sync : entry_type for salary_ms}
        {--created-by=1 : user id for salary_ms.created_by}
        {--dry-run : Preview only, no DB changes}';

    protected $description = 'Update emps.gross_salary from a JSON export of Oracle EMP (matched by emp_code), and log changes to salary_ms. No Oracle connectivity needed.';

    public function handle(): int
    {
        $path = base_path($this->option('path'));
        if (!file_exists($path)) {
            $this->error("File not found: {$path}");
            return 1;
        }

        $rows = json_decode(file_get_contents($path), true);
        if (!is_array($rows)) {
            $this->error("Invalid JSON in {$path}");
            return 1;
        }

        $dryRun = $this->option('dry-run');
        if ($dryRun) {
            $this->warn('DRY RUN - No changes will be made.');
        }

        return $this->syncEmpSalaryRows(
            $rows,
            $dryRun,
            $this->option('effective-from'),
            $this->option('entry-type'),
            (int) $this->option('created-by')
        );
    }
}
