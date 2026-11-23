<?php

namespace App\Http\Controllers\Policy\Concerns;

use App\Models\Policy\Policy;
use App\Models\Policy\PolicyAcknowledgement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait PolicyDocuments
{
    /** Company name expression for emps aliased as "e". */
    protected function companyNameSql(): string
    {
        return "CASE e.company_type
                    WHEN 'BU'  THEN (SELECT bu_name    FROM company_bu_levels    WHERE id = e.company_id)
                    WHEN 'SBU' THEN (SELECT sbu_name   FROM company_sbu_levels   WHERE id = e.company_id)
                    WHEN 'BO'  THEN (SELECT brand_name FROM company_brand_levels WHERE id = e.company_id)
                END";
    }

    /** Employee details block for the form, or null when the employee does not exist. */
    protected function employeeDetails(int $empId): ?array
    {
        $row = DB::table('emps as e')
            ->leftJoin('departments as d', 'd.id', '=', 'e.department_id')
            ->leftJoin('designations as g', 'g.id', '=', 'e.designation_id')
            ->leftJoin('emp_contacts as c', 'c.emp_mid', '=', 'e.id')
            ->where('e.id', $empId)
            ->select(
                'e.id', 'e.emp_code', 'e.full_name', 'e.doj',
                'd.depart_name', 'g.desig_name', 'c.office_email'
            )
            ->first();

        if (! $row) {
            return null;
        }

        $email = $row->office_email ?: DB::table('users')
            ->where('emp_id', $empId)->whereNotNull('email')->where('email', '<>', '')
            ->orderByDesc('active')->value('email');

        return [
            'id'          => $row->id,
            'name'        => $row->full_name,
            'code'        => $row->emp_code,
            'department'  => $row->depart_name,
            'designation' => $row->desig_name,
            'email'       => $email,
            'doj'         => $row->doj ? date('d-M-Y', strtotime($row->doj)) : null,
        ];
    }

    /**
     * Two-page form (staff copy + office copy) in the advisory's original layout.
     * When the employee has already accepted, the acknowledgment block carries that record.
     */
    protected function formPdf(Policy $policy, ?array $employee)
    {
        $ack = $employee
            ? PolicyAcknowledgement::with('acknowledgedBy:id,name')
                ->where('policy_id', $policy->id)->where('emp_id', $employee['id'])->first()
            : null;

        $logo = $this->logoDataUri();
        $pdf  = Pdf::loadView('policy.pdf.form', compact('policy', 'employee', 'logo', 'ack'))
            ->setPaper('a4', 'portrait');

        $name = Str::slug($policy->title) . '-v' . $policy->version
            . ($employee ? '-' . Str::slug($employee['code'] ?: $employee['id']) : '-blank')
            . ($ack ? '-accepted' : '') . '.pdf';

        return $pdf->download($name);
    }

    protected function logoDataUri(): ?string
    {
        $path = base_path('resources/images/appimages/galaxy_policy_logo.png');

        return is_file($path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($path)) : null;
    }

    protected function attachmentResponse(Policy $policy)
    {
        abort_unless($policy->attachment_path && Storage::disk('local')->exists($policy->attachment_path), 404);

        return Storage::disk('local')->download($policy->attachment_path, $policy->attachment_name ?: basename($policy->attachment_path));
    }
}
