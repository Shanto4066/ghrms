<?php

namespace App\Models\Transfer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\emp\Emp;
use App\Models\User;
use App\Services\EmployeeHistoryService;
use App\Services\ServiceBookSalaryService;

class EmpTransfer extends Model
{
    use HasFactory;

    protected $table = 'emp_transfers';
    protected $fillable = [
        'emp_id',
        'transfer_type',
        'effective_date',
        'action_date',
        'status',
        'created_by_user_id',
    ];
    public function employee()
    {
        return $this->belongsTo(Emp::class, 'emp_id', 'id');
    }
    public function details()
    {
        return $this->hasMany(EmpTransferDetail::class, 'emp_transfer_id', 'id');
    }
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }

    /** Employee fields a transfer is allowed to change. */
    public const APPLICABLE_FIELDS = [
        'company_type',
        'company_id',
        'emp_code',
        'department_id',
        'designation_id',
        'line_manager',
        'hobu',
        'shift_id',
        'gross_salary',
    ];

    public function salaryDistributions()
    {
        return $this->hasMany(EmpTransferSalaryDistribution::class, 'emp_transfer_id', 'id');
    }

    /** salary_ms.entry_type written when a transfer configures a new salary. */
    public const SALARY_ENTRY_TYPE = 'Special Review Transfer';

    /**
     * Write this transfer's changes to the employee record and mark it Applied.
     * Caller is responsible for wrapping this in a DB transaction.
     */
    // public function apply()
    // {
    //     $emp = Emp::findOrFail($this->emp_id);
    //     $isOld = (int) $this->transfer_type === 2;
    //     $gross = null;
    //     foreach ($this->details()->get() as $detail) {
    //         if (in_array($detail->field_name, self::APPLICABLE_FIELDS, true)) {
    //             $emp->{$detail->field_name} = $detail->to_value;
    //         }
    //     }

    //     $distribution = $this->salaryDistributions()->get();
    //     if ($distribution->isNotEmpty()) {
    //         // Gross = sum of company amounts, so emps, salary_ms and salary_ds always agree.
    //         $gross = $distribution->unique(fn($r) => $r->company_type . '_' . $r->company_id)->sum('company_amount');
    //         $emp->gross_salary = $gross;
    //     }

    //     // Set explicitly: Emp's CreatedUpdatedBy trait reads auth()->user(), which is null
    //     // when the scheduled command (transfer:apply-scheduled) applies the transfer.
    //     $emp->updated_by = auth()->id() ?? $this->created_by_user_id;
    //     $emp->save();

    //     if ($distribution->isNotEmpty()) {
    //         $this->createSalaryFromDistribution($emp, $distribution, $gross);
    //     }

    //     $transferDetails = [];
    //     foreach ($this->details()->get() as $detail) {
    //         $transferDetails[] = [
    //             'field_name' => $detail->field_name,
    //             'from_value' => $detail->from_value,
    //             'to_value'   => $detail->to_value,
    //         ];
    //     }

    //     EmployeeHistoryService::recordTransfer(
    //         $emp,
    //         $transferDetails,
    //         'Transfer applied to employee record',
    //         $this->effective_date,
    //         $this->id,
    //         auth()->id() ?? $this->created_by_user_id
    //     );

    //     $this->update(['status' => 'Applied']);
    // }

    public function apply()
    {
        $emp   = Emp::findOrFail($this->emp_id);
        $isOld = (int) $this->transfer_type === 2;

        $distribution = $this->salaryDistributions()->get();
        $gross = null;
        if ($distribution->isNotEmpty()) {
            // Gross = sum of company amounts, so emps, salary_ms and salary_ds always agree.
            $gross = $distribution->unique(fn($r) => $r->company_type . '_' . $r->company_id)->sum('company_amount');
        } 

        // 1. Only update the employee's current record in `emps` if it is a NEW transfer
        if (! $isOld) {
            foreach ($this->details()->get() as $detail) {
                if (in_array($detail->field_name, self::APPLICABLE_FIELDS, true)) {
                    $emp->{$detail->field_name} = $detail->to_value;
                }
            }

            if ($gross !== null) {
                $emp->gross_salary = $gross;
            }

            // Set explicitly: Emp's CreatedUpdatedBy trait reads auth()->user(), which is null
            // when the scheduled command (transfer:apply-scheduled) applies the transfer.
            $emp->updated_by = auth()->id() ?? $this->created_by_user_id;
            $emp->save();
        }

        // 2. If salary distribution exists, create the salary records
        if ($distribution->isNotEmpty()) {
            $this->createSalaryFromDistribution($emp, $distribution, $gross, $isOld);
        } else {
            // Fallback: if no distribution provided, check if gross_salary was provided in transfer fields
            $grossDetail = $this->details->firstWhere('field_name', 'gross_salary');
            $grossVal = $grossDetail && is_numeric($grossDetail->to_value) ? (float) $grossDetail->to_value : null;

            if ($grossVal !== null && $grossVal > 0) {
                $this->createSalaryFromGross($emp, $grossVal, $isOld);
            }
        }

        $transferDetails = [];
        foreach ($this->details()->get() as $detail) {
            $transferDetails[] = [
                'field_name' => $detail->field_name,
                'from_value' => $detail->from_value,
                'to_value'   => $detail->to_value,
            ];
        }

        EmployeeHistoryService::recordTransfer(
            $emp,
            $transferDetails,
            $isOld ? 'Historical transfer recorded' : 'Transfer applied to employee record',
            $this->effective_date,
            $this->id,
            auth()->id() ?? $this->created_by_user_id
        );

        $this->update(['status' => 'Applied']);
    }

    /**
     * New active salary_ms + salary_ds rows from the transfer's distribution; the employee's
     * previously active salary becomes Inactive (salary_ms.status: 1 Active, 2 Inactive, 3 Hold).
     * Query builder on purpose: the salary models' CreatedUpdatedBy trait needs a logged-in
     * user, which the scheduled command does not have.
     */
    // private function createSalaryFromDistribution(Emp $emp, $distribution, $gross)
    // {
    //     $now       = now();
    //     $createdBy = $this->created_by_user_id;

    //     DB::table('salary_ms')
    //         ->where('emp_mid', $emp->id)
    //         ->where('status', 1)
    //         ->update(['status' => 2, 'updated_by' => $createdBy, 'updated_at' => $now]);

    //     $salaryMid = DB::table('salary_ms')->insertGetId([
    //         'emp_mid'        => $emp->id,
    //         'emp_code'       => $emp->emp_code,
    //         'designation_id' => $emp->designation_id,
    //         'full_name'      => $emp->full_name,
    //         'gross_salary'   => $gross,
    //         'effective_from' => $this->effective_date,
    //         'entry_type'     => self::SALARY_ENTRY_TYPE,
    //         'status'         => 1,
    //         'created_by'     => $createdBy,
    //         'created_at'     => $now,
    //         'updated_at'     => $now,
    //     ]);

    //     $rows = $distribution->map(fn($d) => [
    //         'salary_mid'      => $salaryMid,
    //         'emp_mid'         => $emp->id,
    //         'company_type'    => $d->company_type,
    //         'company_id'      => $d->company_id,
    //         'payment_type'    => $d->payment_type,
    //         'bank_name'       => $d->bank_name,
    //         'account_no'      => $d->account_no,
    //         'type'            => $d->type,
    //         'payroll_item_id' => $d->payroll_item_id,
    //         'effective_from'  => $this->effective_date,
    //         'status'          => 1,
    //         'amount'          => $d->amount,
    //         'company_amount'  => $d->company_amount,
    //         'created_by'      => $createdBy,
    //         'created_at'      => $now,
    //         'updated_at'      => $now,
    //     ])->all();

    //     DB::table('salary_ds')->insert($rows);
    //     // Populate service_book_salary_ds based on current company policy
    //     ServiceBookSalaryService::populateForSalaryMaster(
    //         $salaryMid,
    //         $emp,
    //         (float) $gross,
    //         $this->effective_date,
    //         $createdBy,
    //         1
    //     );
    // }

    private function createSalaryFromDistribution(Emp $emp, $distribution, $gross, bool $isOld = false)
    {
        $now          = now();
        $createdBy    = $this->created_by_user_id;
        $salaryStatus = $isOld ? 2 : 1; // 1 = Active, 2 = Inactive

        // For regular transfers, mark previously active salary as Inactive.
        // For OLD transfers, preserve the employee's current active salary!
        if (! $isOld) {
            DB::table('salary_ms')
                ->where('emp_mid', $emp->id)
                ->where('status', 1)
                ->update(['status' => 2, 'updated_by' => $createdBy, 'updated_at' => $now]);
        }

        // Snapshot details from the transfer target (or fall back to employee's profile)
        $designationId = $this->details->firstWhere('field_name', 'designation_id')?->to_value ?? $emp->designation_id;
        $empCode       = $this->details->firstWhere('field_name', 'emp_code')?->to_value ?? $emp->emp_code;

        $salaryMid = DB::table('salary_ms')->insertGetId([
            'emp_mid'        => $emp->id,
            'emp_code'       => $empCode,
            'designation_id' => $designationId,
            'full_name'      => $emp->full_name,
            'gross_salary'   => $gross,
            'effective_from' => $this->effective_date,
            'entry_type'     => self::SALARY_ENTRY_TYPE,
            'status'         => $salaryStatus, // <-- 2 if old transfer, 1 if new transfer
            'created_by'     => $createdBy,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        $rows = $distribution->map(fn($d) => [
            'salary_mid'      => $salaryMid,
            'emp_mid'         => $emp->id,
            'company_type'    => $d->company_type,
            'company_id'      => $d->company_id,
            'payment_type'    => $d->payment_type,
            'bank_name'       => $d->bank_name,
            'account_no'      => $d->account_no,
            'type'            => $d->type,
            'payroll_item_id' => $d->payroll_item_id,
            'effective_from'  => $this->effective_date,
            'status'          => $salaryStatus, // <-- 2 if old transfer, 1 if new transfer
            'amount'          => $d->amount,
            'company_amount'  => $d->company_amount,
            'created_by'      => $createdBy,
            'created_at'      => $now,
            'updated_at'      => $now,
        ])->all();

        DB::table('salary_ds')->insert($rows);

        // Clone employee with the transfer's company so the correct policy is used
        $salaryEmp = clone $emp;
        if ($isOld) {
            $salaryEmp->company_type   = $this->details->firstWhere('field_name', 'company_type')?->to_value ?? $emp->company_type;
            $salaryEmp->company_id     = $this->details->firstWhere('field_name', 'company_id')?->to_value ?? $emp->company_id;
            $salaryEmp->designation_id = $designationId;
            $salaryEmp->emp_code       = $empCode;
        }

        // Populate service_book_salary_ds with inactive status (2) if old transfer
        ServiceBookSalaryService::populateForSalaryMaster(
            $salaryMid,
            $salaryEmp,
            (float) $gross,
            $this->effective_date,
            $createdBy,
            $salaryStatus
        );
    }

    /**
     * Create salary_ms and populate service_book_salary_ds when no manual distribution
     * is configured, using the employee/transfer company policy.
     */
    private function createSalaryFromGross(Emp $emp, float $gross, bool $isOld = false): void
    {
        $now          = now();
        $createdBy    = auth()->id() ?? $this->created_by_user_id;
        $salaryStatus = $isOld ? 2 : 1; // 2 = Inactive (historical), 1 = Active

        // For regular transfers, mark previously active salary as Inactive.
        // For old transfers, preserve the employee's current active salary.
        if (! $isOld) {
            DB::table('salary_ms')
                ->where('emp_mid', $emp->id)
                ->where('status', 1)
                ->update(['status' => 2, 'updated_by' => $createdBy, 'updated_at' => $now]);
        }

        // Resolve snapshot employee code and designation
        $designationId = $this->details->firstWhere('field_name', 'designation_id')?->to_value ?? $emp->designation_id;
        $empCode       = $this->details->firstWhere('field_name', 'emp_code')?->to_value ?? $emp->emp_code;

        // 1. Populate salary_ms
        $salaryMid = DB::table('salary_ms')->insertGetId([
            'emp_mid'        => $emp->id,
            'emp_code'       => $empCode,
            'designation_id' => $designationId,
            'full_name'      => $emp->full_name,
            'gross_salary'   => $gross,
            'effective_from' => $this->effective_date,
            'entry_type'     => self::SALARY_ENTRY_TYPE,
            'status'         => $salaryStatus,
            'created_by'     => $createdBy,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        // 2. Clone employee with the transfer company snapshot to look up the correct policy
        $salaryEmp = clone $emp;
        if ($isOld) {
            $salaryEmp->company_type   = $this->details->firstWhere('field_name', 'company_type')?->to_value ?? $emp->company_type;
            $salaryEmp->company_id     = $this->details->firstWhere('field_name', 'company_id')?->to_value ?? $emp->company_id;
            $salaryEmp->designation_id = $designationId;
            $salaryEmp->emp_code       = $empCode;
        }

        // 3. Populate service_book_salary_ds using the policy
        ServiceBookSalaryService::populateForSalaryMaster(
            $salaryMid,
            $salaryEmp,
            $gross,
            $this->effective_date,
            $createdBy,
            $salaryStatus
        );
    }
}
