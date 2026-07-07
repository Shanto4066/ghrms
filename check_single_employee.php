<?php

/**
 * This script finds managers who have active employees > 0
 * Filters by emp_status='Active' and groups by lm_id
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "==========================================\n";
    echo "Managers with Active Employees (> 0)\n";
    echo "Grouped by Manager (lm_id)\n";
    echo "==========================================\n\n";

    // Query to find managers who have at least 1 active employee
    $groupedResults = DB::table('v_emp_info')
        ->select('lm_id', 'full_name', 'desig_name', 'emp_code', 'lm_name')
        ->where('emp_status', 'Active')
        ->whereNotNull('lm_id')
        ->where('lm_id', '!=', '')
        ->get()
        ->groupBy('lm_id')
        ->filter(function ($group) {
            return $group->count() > 0;
        });

    if ($groupedResults->count() > 0) {
        $totalEmployees = $groupedResults->flatten()->count();
        echo "Total Managers Found: " . $groupedResults->count() . "\n";
        echo "Total Active Employees: " . $totalEmployees . "\n\n";

        // Prepare CSV data-fhtdsd
        $csvData = [];
        $csvData[] = ['Manager Name', 'Manager Designation', 'Manager Company', 'Total Employee Under Manager'];

        foreach ($groupedResults as $lmId => $employees) {
            $employeeCount = $employees->count();

            // Get manager details from v_emp_info
            $managerInfo = DB::table('v_emp_info')
                ->select('full_name', 'desig_name', 'company')
                ->where('id', $lmId)
                ->first();

            $managerName = $managerInfo->full_name ?? ($employees->first()->lm_name ?? 'N/A');
            $managerDesignation = $managerInfo->desig_name ?? 'N/A';
            $managerCompany = $managerInfo->company ?? 'N/A';

            echo "\n" . str_repeat("=", 130) . "\n";
            echo "Manager ID: " . $lmId . " | Manager Name: " . $managerName . " | Active Employees: " . $employeeCount . "\n";
            echo "Manager Designation: " . $managerDesignation . " | Manager Company: " . $managerCompany . "\n";
            echo str_repeat("=", 130) . "\n";

            // Add to CSV data (one row per manager)
            $csvData[] = [
                $managerName,
                $managerDesignation,
                $managerCompany,
                $employeeCount
            ];
        }

        // Generate CSV file
        $csvFileName = 'managers_active_employees_' . date('Y-m-d_His') . '.csv';
        $csvFilePath = __DIR__ . '/' . $csvFileName;

        $csvFile = fopen($csvFilePath, 'w');

        // Add BOM for UTF-8 (helps Excel display Bengali/Unicode correctly)
        fprintf($csvFile, chr(0xEF) . chr(0xBB) . chr(0xBF));

        foreach ($csvData as $row) {
            fputcsv($csvFile, $row);
        }

        fclose($csvFile);

        echo "\n" . str_repeat("=", 130) . "\n";
        echo "Query completed successfully!\n";
        echo "CSV file generated: " . $csvFileName . "\n";
        echo "File location: " . $csvFilePath . "\n";
    } else {
        echo "No managers found with active employees.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
