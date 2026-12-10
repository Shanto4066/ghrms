<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ServiceBookCapacityService
{
    /**
     * Calibrated layout constants derived from serviceBook.blade.php (A5)
     * and serviceBookA4.blade.php (A4) at 96 DPI.
     *
     * Fixed inner page counts: owner=4, wages=4, leave=4, conduct=3.
     */
    private const FORMAT_SPECS = [
        'a5' => [
            'base_row_px'   => 22.0,
            'extra_line_px' => 13.0,
            'sections' => [
                'owner' => [
                    'label'          => 'Owner',
                    'total_px'       => 2080.0, // 4 pages * ~520px usable tbody
                    'chars_per_line' => 22,     // 24% of ~484px table width at 0.5rem
                ],
                'wages' => [
                    'label'          => 'Wages',
                    'total_px'       => 1980.0, // 4 pages * ~495px (2-row thead)
                    'chars_per_line' => 13,     // 15% of ~484px table width at 0.5rem
                ],
                'leave' => [
                    'label'          => 'Leave',
                    'total_px'       => 2080.0, // 4 pages * ~520px usable tbody
                    'chars_per_line' => 16,     // 18% of ~484px table width at 0.5rem
                ],
                'conduct' => [
                    'label'          => 'Conduct',
                    'total_px'       => 1530.0, // 3 pages * ~510px (page 0 has note)
                    'chars_per_line' => 48,     // 51% of ~484px table width at 0.5rem
                ],
            ],
        ],
        'a4' => [
            'base_row_px'   => 26.0,
            'extra_line_px' => 15.5,
            'sections' => [
                'owner' => [
                    'label'          => 'Owner',
                    'total_px'       => 3220.0, // 4 pages * ~805px usable tbody
                    'chars_per_line' => 28,     // 24% of ~718px table width at 0.6rem
                ],
                'wages' => [
                    'label'          => 'Wages',
                    'total_px'       => 3100.0, // 4 pages * ~775px (2-row thead)
                    'chars_per_line' => 18,     // 16% of ~718px table width at 0.6rem
                ],
                'leave' => [
                    'label'          => 'Leave',
                    'total_px'       => 3220.0, // 4 pages * ~805px usable tbody
                    'chars_per_line' => 21,     // 18% of ~718px table width at 0.6rem
                ],
                'conduct' => [
                    'label'          => 'Conduct',
                    'total_px'       => 2380.0, // 3 pages * ~793px (page 0 has note)
                    'chars_per_line' => 60,     // 51% of ~718px table width at 0.6rem
                ],
            ],
        ],
    ];

    /**
     * Hybrid A5 and A4 Service Book capacity resolver:
     * - Uses Option B (exact DOM-measured values cached in sb_books) when present and fresh.
     * - Falls back to Option A (calibrated PHP line-wrap estimator) when missing or stale.
     *
     * @param  \Illuminate\Support\Collection  $employees
     * @return \Illuminate\Support\Collection
     */
    public function attachToEmployees(Collection $employees): Collection
    {
        $activeEmployees = $employees->filter(fn ($emp) => (int) ($emp->has_active_book ?? 0) === 1);

        if ($activeEmployees->isEmpty()) {
            return $employees->map(fn ($emp) => $this->clearCapacityAttributes($emp));
        }

        $activeEmpIds = $activeEmployees->pluck('id')->unique()->values()->all();

        // Only query source timestamps if at least one employee has a cached DOM measurement
        $hasAnyCache = $activeEmployees->contains(function ($emp) {
            return $emp->cached_capacity_pct_a5 !== null || $emp->cached_capacity_pct_a4 !== null;
        });

        $latestChangeByEmp = $hasAnyCache
            ? $this->loadLatestSourceChangeByEmployee($activeEmpIds)
            : [];

        $freshCache = [];
        $needsEstimationEmps = collect();

        foreach ($activeEmployees as $emp) {
            $empId = $emp->id;
            $latestChange = $latestChangeByEmp[$empId] ?? null;

            $a5Fresh = $this->extractFreshCachedFormat($emp, 'a5', $latestChange);
            $a4Fresh = $this->extractFreshCachedFormat($emp, 'a4', $latestChange);

            $freshCache[$empId] = [
                'a5' => $a5Fresh,
                'a4' => $a4Fresh,
            ];

            if ($a5Fresh === null || $a4Fresh === null) {
                $needsEstimationEmps->push($emp);
            }
        }

        $ownerTextsByEmp   = [];
        $wagesTextsByEmp   = [];
        $leaveTextsByEmp   = [];
        $conductTextsByEmp = [];

        if ($needsEstimationEmps->isNotEmpty()) {
            $estIds            = $needsEstimationEmps->pluck('id')->unique()->values()->all();
            $bookScopeByEmp    = [];
            foreach ($needsEstimationEmps as $estEmp) {
                $bookScopeByEmp[$estEmp->id] = [
                    'seq'            => (int) ($estEmp->active_book_seq ?? 1),
                    'effective_date' => $estEmp->active_effective_date ?? null,
                    'window_end_date' => $estEmp->active_window_end_date ?? null,
                ];
            }
            $ownerTextsByEmp   = $this->loadOwnerRowTexts($needsEstimationEmps, $estIds, $bookScopeByEmp);
            $wagesTextsByEmp   = $this->loadWagesRowTexts($estIds, $bookScopeByEmp);
            $leaveTextsByEmp   = $this->loadLeaveRowTexts($estIds, $bookScopeByEmp);
            $conductTextsByEmp = $this->loadConductRowTexts($estIds, $bookScopeByEmp);
        }

        return $employees->map(function ($emp) use (
            $freshCache,
            $ownerTextsByEmp,
            $wagesTextsByEmp,
            $leaveTextsByEmp,
            $conductTextsByEmp
        ) {
            if ((int) ($emp->has_active_book ?? 0) !== 1) {
                return $this->clearCapacityAttributes($emp);
            }

            $empId  = $emp->id;
            $cached = $freshCache[$empId] ?? ['a5' => null, 'a4' => null];

            $sectionTexts = null;
            $getSectionTexts = function () use (&$sectionTexts, $empId, $ownerTextsByEmp, $wagesTextsByEmp, $leaveTextsByEmp, $conductTextsByEmp) {
                if ($sectionTexts === null) {
                    $sectionTexts = [
                        'owner'   => $ownerTextsByEmp[$empId] ?? [],
                        'wages'   => $wagesTextsByEmp[$empId] ?? [],
                        'leave'   => $leaveTextsByEmp[$empId] ?? [],
                        'conduct' => $conductTextsByEmp[$empId] ?? [],
                    ];
                }
                return $sectionTexts;
            };

            if ($cached['a5'] !== null) {
                $a5 = $cached['a5'];
            } else {
                $a5 = $this->calculateForFormat('a5', $getSectionTexts());
                $a5['source'] = 'estimated';
            }

            if ($cached['a4'] !== null) {
                $a4 = $cached['a4'];
            } else {
                $a4 = $this->calculateForFormat('a4', $getSectionTexts());
                $a4['source'] = 'estimated';
            }

            $emp->capacity_pct_a5       = $a5['max_pct'];
            $emp->capacity_section_a5   = $a5['bottleneck'];
            $emp->capacity_breakdown_a5 = $a5['breakdown'];
            $emp->capacity_source_a5    = $a5['source'];

            $emp->capacity_pct_a4       = $a4['max_pct'];
            $emp->capacity_section_a4   = $a4['bottleneck'];
            $emp->capacity_breakdown_a4 = $a4['breakdown'];
            $emp->capacity_source_a4    = $a4['source'];

            return $emp;
        });
    }

    private function clearCapacityAttributes(object $emp): object
    {
        $emp->capacity_pct_a5       = null;
        $emp->capacity_pct_a4       = null;
        $emp->capacity_section_a5   = null;
        $emp->capacity_section_a4   = null;
        $emp->capacity_breakdown_a5 = null;
        $emp->capacity_breakdown_a4 = null;
        $emp->capacity_source_a5    = null;
        $emp->capacity_source_a4    = null;

        return $emp;
    }

    private function extractFreshCachedFormat(object $emp, string $format, ?Carbon $latestChange): ?array
    {
        $pctProp       = "cached_capacity_pct_{$format}";
        $sectionProp   = "cached_capacity_section_{$format}";
        $breakdownProp = "cached_capacity_breakdown_{$format}";
        $measuredProp  = "capacity_measured_{$format}_at";

        $pct        = $emp->{$pctProp} ?? null;
        $measuredAt = $emp->{$measuredProp} ?? null;

        if ($pct === null || $measuredAt === null) {
            return null;
        }

        $measuredCarbon = Carbon::parse($measuredAt);
        if ($latestChange !== null && $latestChange->greaterThan($measuredCarbon)) {
            return null;
        }

        $rawBreakdown = $emp->{$breakdownProp} ?? null;
        $breakdown = is_string($rawBreakdown)
            ? json_decode($rawBreakdown, true)
            : (is_array($rawBreakdown) ? $rawBreakdown : null);

        if (! is_array($breakdown)) {
            return null;
        }

        return [
            'max_pct'    => (int) $pct,
            'bottleneck' => $emp->{$sectionProp} ?: 'Owner',
            'breakdown'  => $breakdown,
            'source'     => 'dom',
        ];
    }

    private function loadLatestSourceChangeByEmployee(array $activeEmpIds): array
    {
        $latest = [];

        $recordMax = function ($empId, $timestamp) use (&$latest) {
            if (! $timestamp) {
                return;
            }
            $ts = Carbon::parse($timestamp);
            if (! isset($latest[$empId]) || $ts->greaterThan($latest[$empId])) {
                $latest[$empId] = $ts;
            }
        };

        $transferMax = DB::table('emp_transfers')
            ->whereIn('emp_id', $activeEmpIds)
            ->where('status', 'Applied')
            ->groupBy('emp_id')
            ->selectRaw('emp_id, MAX(updated_at) AS max_ts')
            ->get();
        foreach ($transferMax as $row) {
            $recordMax($row->emp_id, $row->max_ts);
        }

        $salaryMax = DB::table('salary_ms')
            ->whereIn('emp_mid', $activeEmpIds)
            ->groupBy('emp_mid')
            ->selectRaw('emp_mid, MAX(updated_at) AS max_ts')
            ->get();
        foreach ($salaryMax as $row) {
            $recordMax($row->emp_mid, $row->max_ts);
        }

        $memoMax = DB::table('memo_recipients')
            ->join('memos', 'memos.id', '=', 'memo_recipients.memo_id')
            ->whereIn('memo_recipients.emp_mid', $activeEmpIds)
            ->whereNull('memos.deleted_at')
            ->where('memos.post_to_service_book', 1)
            ->whereIn('memos.status', ['issued', 'acknowledged'])
            ->groupBy('memo_recipients.emp_mid')
            ->selectRaw('memo_recipients.emp_mid, MAX(memos.updated_at) AS max_ts')
            ->get();
        foreach ($memoMax as $row) {
            $recordMax($row->emp_mid, $row->max_ts);
        }

        $leaveMax = DB::table('leaves')
            ->whereIn('emp_mid', $activeEmpIds)
            ->groupBy('emp_mid')
            ->selectRaw('emp_mid, MAX(updated_at) AS max_ts')
            ->get();
        foreach ($leaveMax as $row) {
            $recordMax($row->emp_mid, $row->max_ts);
        }

        $globalPeriodMax = DB::table('leave_periods')->max('updated_at');
        if ($globalPeriodMax) {
            foreach ($activeEmpIds as $empId) {
                $recordMax($empId, $globalPeriodMax);
            }
        }

        return $latest;
    }

    private function calculateForFormat(string $format, array $sectionTexts): array
    {
        $spec       = self::FORMAT_SPECS[$format];
        $baseRowPx  = $spec['base_row_px'];
        $extraPx    = $spec['extra_line_px'];
        $breakdown  = [];
        $maxPct     = 0;
        $bottleneck = 'Owner';

        foreach ($spec['sections'] as $secKey => $secSpec) {
            $texts      = $sectionTexts[$secKey] ?? [];
            $usedPx     = 0.0;
            $charsLimit = max(1, (int) $secSpec['chars_per_line']);

            foreach ($texts as $text) {
                $len    = mb_strlen(trim((string) $text));
                $lines  = max(1, (int) ceil($len / $charsLimit));
                $usedPx += $baseRowPx + (($lines - 1) * $extraPx);
            }

            $pct = (int) min(100, round(($usedPx / $secSpec['total_px']) * 100));
            $breakdown[$secKey] = $pct;

            if ($pct >= $maxPct) {
                $maxPct     = $pct;
                $bottleneck = $secSpec['label'];
            }
        }

        return [
            'max_pct'    => $maxPct,
            'bottleneck' => $bottleneck,
            'breakdown'  => $breakdown,
        ];
    }

    private function isDateInBookScope(?string $recordDate, array $scope): bool
    {
        if (! $recordDate) {
            return true;
        }

        $recTs         = strtotime($recordDate);
        $effectiveDate = $scope['effective_date'] ?? null;
        $windowEndDate = $scope['window_end_date'] ?? null;

        if ($effectiveDate && $recTs < strtotime($effectiveDate)) {
            return false;
        }
        if ($windowEndDate && $recTs > strtotime($windowEndDate)) {
            return false;
        }

        return true;
    }

    private function loadOwnerRowTexts(Collection $activeEmployees, array $activeEmpIds, array $bookScopeByEmp = []): array
    {
        $buCompanies = DB::table('company_bu_levels')
            ->where('status', 'Active')
            ->select('id', 'bu_name', 'bu_name_bn', 'bu_full_address_bn')
            ->get()
            ->keyBy('id');

        $sbuCompanies = DB::table('company_sbu_levels')
            ->where('status', 'Active')
            ->select('id', 'sbu_name', 'sbu_name_bn', 'sbu_full_address_bn')
            ->get()
            ->keyBy('id');

        $brandCompanies = DB::table('company_brand_levels')
            ->where('status', 'Active')
            ->select('id', 'brand_name', 'brand_name_bn', 'brand_full_address_bn')
            ->get()
            ->keyBy('id');

        $resolveCompanyText = function (?string $type, $id) use ($buCompanies, $sbuCompanies, $brandCompanies): string {
            if (! $type || ! $id) {
                return '';
            }
            if ($type === 'BU' && isset($buCompanies[$id])) {
                $c = $buCompanies[$id];
                return trim(($c->bu_name_bn ?: $c->bu_name) . ($c->bu_full_address_bn ? ', ' . $c->bu_full_address_bn : ''));
            }
            if ($type === 'SBU' && isset($sbuCompanies[$id])) {
                $c = $sbuCompanies[$id];
                return trim(($c->sbu_name_bn ?: $c->sbu_name) . ($c->sbu_full_address_bn ? ', ' . $c->sbu_full_address_bn : ''));
            }
            if ($type === 'BO' && isset($brandCompanies[$id])) {
                $c = $brandCompanies[$id];
                return trim(($c->brand_name_bn ?: $c->brand_name) . ($c->brand_full_address_bn ? ', ' . $c->brand_full_address_bn : ''));
            }
            return '';
        };

        $transfers = DB::table('emp_transfers')
            ->whereIn('emp_id', $activeEmpIds)
            ->where('status', 'Applied')
            ->orderBy('effective_date', 'asc')
            ->orderBy('id', 'asc')
            ->select('id', 'emp_id', 'transfer_type', 'effective_date')
            ->get();

        $transferIds = $transfers->pluck('id')->all();
        $detailsByTransfer = collect();
        if (! empty($transferIds)) {
            $detailsByTransfer = DB::table('emp_transfer_details')
                ->whereIn('emp_transfer_id', $transferIds)
                ->whereIn('field_name', ['company_type', 'company_id'])
                ->get()
                ->groupBy('emp_transfer_id');
        }

        $transfersByEmp = $transfers
            ->filter(fn ($t) => $detailsByTransfer->has($t->id))
            ->groupBy('emp_id');

        $result = [];
        foreach ($activeEmployees as $emp) {
            $scope        = $bookScopeByEmp[$emp->id] ?? ['seq' => 1, 'effective_date' => null];
            $empTransfers = $transfersByEmp->get($emp->id, collect())
                ->filter(fn ($t) => $this->isDateInBookScope($t->effective_date ?? null, $scope))
                ->values();
            $texts = [];

            if ($empTransfers->isEmpty()) {
                $texts[] = $resolveCompanyText($emp->company_type ?? null, $emp->company_id ?? null);
            } else {
                $hasOldTransfer = $empTransfers->contains(fn ($t) => (int) $t->transfer_type === 2);

                if ($hasOldTransfer) {
                    foreach ($empTransfers as $transfer) {
                        $details    = $detailsByTransfer->get($transfer->id, collect());
                        $typeDetail = $details->firstWhere('field_name', 'company_type');
                        $idDetail   = $details->firstWhere('field_name', 'company_id');

                        $compType = $typeDetail->to_value ?? ($emp->company_type ?? null);
                        $compId   = $idDetail->to_value ?? ($emp->company_id ?? null);
                        $texts[]  = $resolveCompanyText($compType, $compId);
                    }
                } else {
                    foreach ($empTransfers as $index => $transfer) {
                        $details    = $detailsByTransfer->get($transfer->id, collect());
                        $typeDetail = $details->firstWhere('field_name', 'company_type');
                        $idDetail   = $details->firstWhere('field_name', 'company_id');

                        if ($index === 0) {
                            $fromType = $typeDetail->from_value ?? ($emp->company_type ?? null);
                            $fromId   = $idDetail->from_value ?? ($emp->company_id ?? null);
                            $texts[]  = $resolveCompanyText($fromType, $fromId);
                        }

                        $toType  = $typeDetail->to_value ?? ($emp->company_type ?? null);
                        $toId    = $idDetail->to_value ?? ($emp->company_id ?? null);
                        $texts[] = $resolveCompanyText($toType, $toId);
                    }
                }
            }

            $result[$emp->id] = $texts;
        }

        return $result;
    }

    private function loadWagesRowTexts(array $activeEmpIds, array $bookScopeByEmp = []): array
    {
        $rows = DB::table('salary_ms as sm')
            ->leftJoin('designations as d', 'd.id', '=', 'sm.designation_id')
            ->whereIn('sm.emp_mid', $activeEmpIds)
            ->select('sm.emp_mid', 'sm.emp_code', 'sm.effective_from', 'd.desig_name', 'd.desig_name_bn')
            ->get();

        $result = [];
        foreach ($rows as $row) {
            $scope = $bookScopeByEmp[$row->emp_mid] ?? ['seq' => 1, 'effective_date' => null];
            if (! $this->isDateInBookScope($row->effective_from ?? null, $scope)) {
                continue;
            }
            $desig = $row->desig_name_bn ?: ($row->desig_name ?: '');
            $code  = $row->emp_code ?: '';
            $result[$row->emp_mid][] = trim($desig . ' / ' . $code);
        }

        return $result;
    }

    private function loadLeaveRowTexts(array $activeEmpIds, array $bookScopeByEmp = []): array
    {
        $periods = DB::table('leave_periods')
            ->orderBy('from_date', 'asc')
            ->select('from_date', 'to_date')
            ->get();

        if ($periods->isEmpty()) {
            return [];
        }

        $balances = DB::table('leave_balance')
            ->whereIn('emp_id', $activeEmpIds)
            ->select('emp_id', 'year', 'leave_name', 'leave_name_bn', 'allocation')
            ->get()
            ->groupBy('emp_id');

        $result = [];
        foreach ($balances as $empId => $empBalances) {
            $scope         = $bookScopeByEmp[$empId] ?? ['seq' => 1, 'effective_date' => null];
            $effectiveDate = $scope['effective_date'] ?? null;
            $windowEndDate = $scope['window_end_date'] ?? null;
            $isSubsequent  = ((int) ($scope['seq'] ?? 1)) > 1;
            $byYear        = $empBalances->groupBy('year');

            foreach ($periods as $period) {
                if ($windowEndDate && strtotime($period->from_date) > strtotime($windowEndDate)) {
                    continue;
                }
                if ($effectiveDate) {
                    if ($isSubsequent && strtotime($period->from_date) < strtotime($effectiveDate)) {
                        continue;
                    }
                    if (! $isSubsequent && strtotime($period->to_date) < strtotime($effectiveDate)) {
                        continue;
                    }
                }
                $year = date('Y', strtotime($period->from_date));
                foreach ($byYear->get($year, collect()) as $b) {
                    $name = $b->leave_name_bn ?: ($b->leave_name ?: '');
                    $result[$empId][] = trim($name . ' (' . $b->allocation . ')');
                }
            }
        }

        return $result;
    }

    private function loadConductRowTexts(array $activeEmpIds, array $bookScopeByEmp = []): array
    {
        $result = [];

        $empMeta = DB::table('emps')
            ->leftJoin('designations as d', 'd.id', '=', 'emps.designation_id')
            ->leftJoin('departments as dep', 'dep.id', '=', 'emps.department_id')
            ->whereIn('emps.id', $activeEmpIds)
            ->select(
                'emps.id',
                'emps.emp_code',
                'emps.full_name',
                'emps.full_name_bn',
                'd.desig_name',
                'd.desig_name_bn',
                'dep.depart_name'
            )
            ->get()
            ->keyBy('id');

        $memos = DB::table('memo_recipients')
            ->join('memos', 'memos.id', '=', 'memo_recipients.memo_id')
            ->join('memo_types', 'memo_types.id', '=', 'memos.memo_type_id')
            ->whereIn('memo_recipients.emp_mid', $activeEmpIds)
            ->whereNull('memos.deleted_at')
            ->where('memos.post_to_service_book', 1)
            ->whereIn('memos.status', ['issued', 'acknowledged'])
            ->orderByDesc('memos.memo_date')
            ->select(
                'memo_recipients.emp_mid',
                'memos.memo_no',
                'memos.memo_date',
                'memos.subject',
                'memos.subject_bn',
                'memos.body',
                'memos.body_bn',
                'memo_types.type_name',
                'memo_types.type_name_bn'
            )
            ->get()
            ->groupBy('emp_mid');

        foreach ($memos as $empId => $rows) {
            $scope    = $bookScopeByEmp[$empId] ?? ['seq' => 1, 'effective_date' => null];
            $filtered = $rows->filter(fn ($m) => $this->isDateInBookScope($m->memo_date ?? null, $scope));
            $emp      = $empMeta->get($empId);

            foreach ($filtered as $m) {
                $typeLabel   = $m->type_name_bn ?: $m->type_name;
                $subjectText = $m->subject_bn ?: $m->subject;
                $rawBody     = $m->body_bn ?: $m->body;
                $plainBody   = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</li>'], ' ', (string) $rawBody)))));

                if ($emp) {
                    $useBn        = ! empty($m->body_bn);
                    $placeholders = [
                        '{employee_name}' => $useBn ? ($emp->full_name_bn ?: $emp->full_name) : ($emp->full_name ?: ''),
                        '{employee_id}'   => $emp->emp_code ?: '',
                        '{designation}'   => $useBn ? ($emp->desig_name_bn ?: $emp->desig_name) : ($emp->desig_name ?: ''),
                        '{department}'    => $emp->depart_name ?: '',
                    ];
                    $plainBody   = strtr($plainBody, $placeholders);
                    $subjectText = strtr((string) $subjectText, $placeholders);
                }

                $noteParts = array_filter([
                    $typeLabel ? "{$typeLabel}: {$subjectText}" : $subjectText,
                    $plainBody,
                    $m->memo_no ? "(স্মারক নং: {$m->memo_no})" : null,
                ]);

                $result[$empId][] = implode(' — ', $noteParts);
            }
        }

        return $result;
    }
}
