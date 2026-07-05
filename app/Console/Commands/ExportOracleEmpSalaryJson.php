<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ExportOracleEmpSalaryJson extends Command
{
    protected $signature = 'salary:export-oracle-json
        {--path=docs/oracle-emp-salary.json : Output JSON file path, relative to project root}';

    protected $description = 'Export EMP_CODE/SALARY from Oracle EMP into a JSON file, for later import on a server without Oracle connectivity';

    public function handle(): int
    {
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

        $outPath = base_path($this->option('path'));
        if (!is_dir(dirname($outPath))) {
            mkdir(dirname($outPath), 0755, true);
        }

        file_put_contents($outPath, json_encode($rows, JSON_PRETTY_PRINT));

        $this->info('Exported ' . count($rows) . " rows to {$outPath}");

        return 0;
    }
}
