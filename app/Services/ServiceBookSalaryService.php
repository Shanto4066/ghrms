<?php

namespace App\Services;

use App\Models\emp\Emp;
use Illuminate\Support\Facades\DB;

class ServiceBookSalaryService
{
    /**
     * Populate service_book_salary_ds for a given salary_ms record
     * based on the policy of the employee's current company.
     */
    public static function populateForSalaryMaster(int $salaryMid, Emp $emp, float $grossSalary, string $effectiveDate, ?int $userId, int $status = 1): void
    {
        $companyType = $emp->company_type;
        $companyId   = $emp->company_id;

        if (!$companyType || !$companyId) {
            return;
        }

        // 1. Fetch the effective payroll policy for the company (latest matching effective_date)
        $payrollMaster = DB::table('payroll_masters')
            ->where('company_type', $companyType)
            ->where('company_id', $companyId)
            ->where('status', 1)
            ->orderByDesc('effective_date')
            ->get();

        if ($payrollMaster->isEmpty()) {
            throw new \Exception(
                "Salary distribution policy is not configured for this company ({$companyType} ID: {$companyId}). Please set distribution policy first for this company."
            );
        }

        $policyDetails = $payrollMaster
            ? DB::table('payroll_details')
                ->whereIn('payroll_master_id', $payrollMaster->pluck('id'))
                ->where('status', 1)
                ->get()
            : collect();

        if ($policyDetails->isEmpty()) {
            throw new \Exception(
                "Salary policy items are not configured for this company ({$companyType} ID: {$companyId}). Please configure policy details first."
            );
        }

        // 2. Clean up previous distribution if any exists for this salary_mid
        DB::table('service_book_salary_ds')->where('salary_mid', $salaryMid)->delete();

        $now = now();
        $type1AmountMap = [];
        $insertRows = [];

        // 3. Process Type 1 (Basic / Salary items)
        foreach ($policyDetails->where('type', 1) as $item) {
            $amount = ($item->amount_type === 'Percentage')
                ? round(((float) $item->percent / 100) * $grossSalary, 2)
                : (float) $item->flat;

            $type1AmountMap[$item->payroll_item_id] = $amount;

            $insertRows[] = [
                'salary_mid'      => $salaryMid,
                'company_type'    => $companyType,
                'company_id'      => $companyId,
                'type'            => 1,
                'payroll_item_id' => $item->payroll_item_id,
                'status'          => $status,
                'amount'          => $amount,
                'company_amount'  => $grossSalary,
                'created_by'      => $userId,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }

        // 4. Process Type 2 (Allowance) & Type 3 (Deduction)
        foreach ($policyDetails->whereIn('type', [2, 3]) as $item) {
            $baseForThis = $grossSalary;
            if (!empty($item->applied_on) && isset($type1AmountMap[$item->applied_on])) {
                $baseForThis = $type1AmountMap[$item->applied_on];
            }

            $amount = ($item->amount_type === 'Percentage')
                ? round(((float) $item->percent / 100) * $baseForThis, 2)
                : (float) $item->flat;

            $insertRows[] = [
                'salary_mid'      => $salaryMid,
                'company_type'    => $companyType,
                'company_id'      => $companyId,
                'type'            => $item->type,
                'payroll_item_id' => $item->payroll_item_id,
                'status'          => $status,
                'amount'          => $amount,
                'company_amount'  => $grossSalary,
                'created_by'      => $userId,
                'created_at'      => $now,
                'updated_at'      => $now,
            ];
        }

        // 5. Single bulk insert for high performance
        if (!empty($insertRows)) {
            DB::table('service_book_salary_ds')->insert($insertRows);
        }
    }
}