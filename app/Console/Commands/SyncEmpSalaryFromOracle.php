<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\SyncsEmpSalaryRows;
use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class SyncEmpSalaryFromOracle extends Command
{
    use SyncsEmpSalaryRows;

    protected $signature = 'salary:sync-from-oracle
        {--effective-from=2025-07-01 : effective_from date for salary_ms}
        {--entry-type=Oracle Sync : entry_type for salary_ms}
        {--created-by=1 : user id for salary_ms.created_by}
        {--dry-run : Preview only, no DB changes}';

    protected $description = 'Update emps.gross_salary from a live Oracle EMP connection (matched by emp_code), and log changes to salary_ms';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        if ($dryRun) {
            $this->warn('DRY RUN - No changes will be made.');
        }

        $scriptPath = base_path('scripts/oracle-emp-export.js');

        $process = new Process(['node', $scriptPath], null, [
            'ORACLE_HOST' => env('ORACLE_HOST'),
            'ORACLE_PORT' => env('ORACLE_PORT', 1521),
            'ORACLE_SERVICE_NAME' => env('ORACLE_SERVICE_NAME'),
            'ORACLE_USERNAME' => env('ORACLE_USERNAME'),
            'ORACLE_PASSWORD' => env('ORACLE_PASSWORD'),
            'ORACLE_CLIENT_LIB_DIR' => env('ORACLE_CLIENT_LIB_DIR', '/opt/oracle/instantclient_23_8'),
            'NODE_PATH' => env('NODE_PATH', '/opt/oracle-sync/node_modules'),
        ]);
        $process->setTimeout(120);
        $process->run();

        if (!$process->isSuccessful()) {
            $this->error('Oracle export failed: ' . $process->getErrorOutput());
            return 1;
        }

        $rows = json_decode($process->getOutput(), true);
        if (!is_array($rows)) {
            $this->error('Invalid JSON from Oracle export.');
            return 1;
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
