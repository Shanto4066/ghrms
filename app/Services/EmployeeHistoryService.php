<?php

namespace App\Services;

use App\Models\emp\Emp;
use App\Models\emp\EmpHistory;
use App\Models\emp\EmploymentType;
use App\Models\departments;
use App\Models\designations;
use App\Models\Branch\Branch;
use App\Models\add_shifts\add_shifts;
use App\Models\company\company_bu_levels;
use App\Models\company\company_sbu_levels;
use App\Models\company\company_brand_levels;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeeHistoryService
{
    /**
     * Map of tracked fields:
     * 'field_name' => ['Section', 'Label', 'Type']
     */
    public const TRACKED_FIELDS = [
        // Personal & Family (General tab)
        'f_name'             => ['General', 'First Name', 'text'],
        'm_name'             => ['General', 'Middle Name', 'text'],
        'l_name'             => ['General', 'Last Name', 'text'],
        'full_name'          => ['General', 'Full Name', 'text'],
        'father_name'        => ['General', "Father's Name", 'text'],
        'mother_name'        => ['General', "Mother's Name", 'text'],
        'spouse_name'        => ['General', 'Spouse Name', 'text'],
        'gender'             => ['General', 'Gender', 'text'],
        'marital_status'     => ['General', 'Marital Status', 'text'],
        'blood_group'        => ['General', 'Blood Group', 'text'],
        'dob'                => ['General', 'Date of Birth', 'date'],
        'birth_place'        => ['General', 'Birth Place', 'text'],
        'religion'           => ['General', 'Religion', 'text'],
        'nationality'        => ['General', 'Nationality', 'text'],

        // Employment & Identity
        'emp_category'       => ['Employment', 'Category', 'text'],
        'machine_id'         => ['Employment', 'Machine ID', 'text'],
        'emp_code'           => ['Employment', 'Card / Emp No', 'text'],
        'nid'                => ['Identity', 'National ID', 'text'],
        'tin'                => ['Identity', 'TIN No.', 'text'],
        'passrort_no'        => ['Identity', 'Passport No.', 'text'],
        'passport_expiry'    => ['Identity', 'Passport Expiry', 'date'],

        // Address
        'present_address'    => ['Address', 'Present Address', 'text'],
        'permanent_address'  => ['Address', 'Permanent Address', 'text'],
        'district'           => ['Address', 'District', 'text'],
        'division'           => ['Address', 'Division', 'text'],
        'country'            => ['Address', 'Country', 'text'],

        // Services Tab
        'designation_id'     => ['Services', 'Designation', 'designation'],
        'department_id'      => ['Services', 'Department', 'department'],
        'gross_salary'       => ['Services', 'Gross Salary', 'currency'],
        'emp_type'           => ['Services', 'Employee Type', 'emp_type'],
        'doj'                => ['Services', 'Joining Date', 'date'],
        'probation_month'    => ['Services', 'Probation (Month)', 'text'],
        'confirmation_due'   => ['Services', 'Confirmation Due Date', 'date'],
        'confirmation_date'  => ['Services', 'Confirmation Date', 'date'],
        'line_manager'       => ['Services', 'Line Manager', 'employee'],
        'hobu'               => ['Services', 'HOBU', 'employee'],
        'office_location'    => ['Services', 'Office Location', 'branch'],
        'company_type'       => ['Services', 'Company Type', 'text'],
        'company_id'         => ['Services', 'Company', 'company'],
        'shift_id'           => ['Services', 'Shift', 'shift'],

        // Bengali representations
        'full_name_bn'       => ['General (BN)', 'Full Name (BN)', 'text'],
        'father_name_bn'     => ['General (BN)', "Father's Name (BN)", 'text'],
        'mother_name_bn'     => ['General (BN)', "Mother's Name (BN)", 'text'],
        'spouse_name_bn'     => ['General (BN)', 'Spouse Name (BN)', 'text'],
        'dob_bn'             => ['General (BN)', 'DOB (BN)', 'text'],
        'nid_bn'             => ['Identity (BN)', 'NID (BN)', 'text'],
        'blood_group_bn'     => ['General (BN)', 'Blood Group (BN)', 'text'],
        'doj_bn'             => ['Services (BN)', 'Joining Date (BN)', 'text'],
        'present_address_bn' => ['Address (BN)', 'Present Address (BN)', 'text'],
        'permanent_address_bn'=> ['Address (BN)', 'Permanent Address (BN)', 'text'],
    ];

    /**
     * Record employee joining
     */
    public static function recordJoin(Emp $emp, ?string $reason = null, ?int $userId = null): ?EmpHistory
    {
        $changes = [];

        foreach (self::TRACKED_FIELDS as $field => [$section, $label, $type]) {
            $val = $emp->{$field} ?? null;
            if ($val !== null && $val !== '') {
                $changes[] = [
                    'section' => $section,
                    'field'   => $field,
                    'label'   => $label,
                    'old'     => '',
                    'new'     => self::resolveDisplayValue($type, $val, $emp),
                ];
            }
        }

        if (empty($changes)) {
            return null;
        }

        return EmpHistory::create([
            'emp_id'               => $emp->id,
            'event_type'           => 'join',
            'title'                => 'Joined the company',
            'reason'               => $reason ?: 'New hire onboarding',
            'effective_date'       => $emp->doj ? Carbon::parse($emp->doj)->toDateString() : now()->toDateString(),
            'performed_by_user_id' => $userId ?: (Auth::id() ?: 1),
            'changes'              => $changes,
        ]);
    }

    /**
     * Record employee edit (detect diff between old and new attributes)
     */
    public static function recordEdit(Emp $emp, array $oldAttributes, array $newAttributes, ?string $reason = null, ?int $userId = null): ?EmpHistory
    {
        $changes = [];

        foreach (self::TRACKED_FIELDS as $field => [$section, $label, $type]) {
            if (!array_key_exists($field, $oldAttributes) && !array_key_exists($field, $newAttributes)) {
                continue;
            }

            $oldVal = $oldAttributes[$field] ?? null;
            $newVal = $newAttributes[$field] ?? null;

            // Normalize empty / null
            $oldNorm = ($oldVal === null || $oldVal === '') ? '' : trim((string)$oldVal);
            $newNorm = ($newVal === null || $newVal === '') ? '' : trim((string)$newVal);

            // Compare dates with normalized format
            if ($type === 'date' && $oldNorm !== '' && $newNorm !== '') {
                try {
                    $oldNorm = Carbon::parse($oldNorm)->toDateString();
                    $newNorm = Carbon::parse($newNorm)->toDateString();
                } catch (\Exception $e) {}
            }

            // Compare currencies
            if ($type === 'currency' && $oldNorm !== '' && $newNorm !== '') {
                $oldNorm = (string)(float)$oldNorm;
                $newNorm = (string)(float)$newNorm;
            }

            if ($oldNorm !== $newNorm) {
                $companyType = $newAttributes['company_type'] ?? ($oldAttributes['company_type'] ?? ($emp->company_type ?? null));
                $changes[] = [
                    'section' => $section,
                    'field'   => $field,
                    'label'   => $label,
                    'old'     => self::resolveDisplayValue($type, $oldVal, $emp, $companyType),
                    'new'     => self::resolveDisplayValue($type, $newVal, $emp, $companyType),
                ];
            }
        }

        if (empty($changes)) {
            return null;
        }

        return EmpHistory::create([
            'emp_id'               => $emp->id,
            'event_type'           => 'edit',
            'title'                => 'Information edited',
            'reason'               => $reason ?: 'information updated',
            'effective_date'       => now()->toDateString(),
            'performed_by_user_id' => $userId ?: (Auth::id() ?: 1),
            'changes'              => $changes,
        ]);
    }

    /**
     * Record employee transfer
     */
    public static function recordTransfer(Emp $emp, array $details, ?string $reason = null, ?string $effectiveDate = null, ?int $transferId = null, ?int $userId = null): ?EmpHistory
    {
        $changes = [];

        foreach ($details as $detail) {
            $field = $detail['field_name'] ?? '';
            $from  = $detail['from_value'] ?? null;
            $to    = $detail['to_value'] ?? null;

            if (isset(self::TRACKED_FIELDS[$field])) {
                [$section, $label, $type] = self::TRACKED_FIELDS[$field];
            } else {
                $section = 'Transfer';
                $label   = ucwords(str_replace('_', ' ', $field));
                $type    = 'text';
            }

            $companyType = $to_company_type ?? ($emp->company_type ?? null);

            $changes[] = [
                'section' => $section,
                'field'   => $field,
                'label'   => $label,
                'old'     => self::resolveDisplayValue($type, $from, $emp, $companyType),
                'new'     => self::resolveDisplayValue($type, $to, $emp, $companyType),
            ];
        }

        if (empty($changes)) {
            return null;
        }

        return EmpHistory::create([
            'emp_id'               => $emp->id,
            'event_type'           => 'transfer',
            'title'                => 'Employee transferred',
            'reason'               => $reason ?: 'Employee transfer applied',
            'effective_date'       => $effectiveDate ? Carbon::parse($effectiveDate)->toDateString() : now()->toDateString(),
            'performed_by_user_id' => $userId ?: (Auth::id() ?: 1),
            'transfer_id'          => $transferId,
            'changes'              => $changes,
        ]);
    }

    /**
     * Resolve raw database values / IDs into human-readable strings
     */
    public static function resolveDisplayValue(string $type, $val, Emp $emp, ?string $companyType = null): string
    {
        if ($val === null || $val === '' || $val === '—') {
            return '—';
        }

        try {
            switch ($type) {
                case 'designation':
                    $d = designations::find($val);
                    return $d ? $d->desig_name : (string)$val;

                case 'department':
                    $d = departments::find($val);
                    return $d ? $d->depart_name : (string)$val;

                case 'emp_type':
                    $et = EmploymentType::find($val);
                    return $et ? ucfirst($et->name) : (string)$val;

                case 'shift':
                    $s = add_shifts::find($val);
                    return $s ? ($s->Shift_name ?? $s->shift_name ?? (string)$val) : (string)$val;

                case 'branch':
                    $b = Branch::find($val);
                    return $b ? $b->branch_name : (string)$val;

                case 'employee':
                    $m = Emp::find($val);
                    return $m ? ($m->full_name ?: $m->emp_code) : (string)$val;

                case 'company':
                    $cType = $companyType ?: $emp->company_type;
                    if ($cType === 'BU') {
                        $bu = company_bu_levels::find($val);
                        return $bu ? $bu->bu_name : (string)$val;
                    } elseif ($cType === 'SBU') {
                        $sbu = company_sbu_levels::find($val);
                        return $sbu ? $sbu->sbu_name : (string)$val;
                    } elseif ($cType === 'BO') {
                        $brand = company_brand_levels::find($val);
                        return $brand ? $brand->brand_name : (string)$val;
                    }
                    return (string)$val;

                case 'date':
                    if (strtotime($val)) {
                        return Carbon::parse($val)->format('d-M-Y');
                    }
                    return (string)$val;

                case 'currency':
                    return is_numeric($val) ? number_format((float)$val, 0) : (string)$val;

                default:
                    return (string)$val;
            }
        } catch (\Throwable $e) {
            return (string)$val;
        }
    }
}
