<?php

namespace App\Services;

use App\Models\BirthdayWishExclusion;
use App\Models\BirthdayWishRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Single source of truth for who gets no birthday wish mail. Used by the
 * birthday:wishes command, the dashboard and the Birthday Wish Control page.
 */
class BirthdayWishFilter
{
    /**
     * @param  array|null  $empIds  limit to these employees; null = all active employees
     * @return array<int, string>   emp id => why the wish is withheld
     */
    public function excluded(?array $empIds = null): array
    {
        $result = [];

        $manual = BirthdayWishExclusion::query();
        if ($empIds !== null) {
            $manual->whereIn('emp_id', $empIds);
        }
        foreach ($manual->get() as $row) {
            $result[(int) $row->emp_id] = 'Excluded individually' . ($row->reason ? ': ' . $row->reason : '');
        }

        foreach (BirthdayWishRule::where('is_active', true)->orderBy('id')->get() as $rule) {
            $query = $this->matching($rule);
            if ($empIds !== null) {
                $query->whereIn('e.id', $empIds);
            } else {
                $query->where('e.status', 'Active');
            }

            foreach ($query->pluck('e.id') as $id) {
                $result[(int) $id] ??= 'Matches a Birthday Wish Control rule';
            }
        }

        return $result;
    }

    /** Employees (table alias "e") matched by one rule. Every condition of the rule must hold. */
    public function matching(BirthdayWishRule $rule): Builder
    {
        $query = DB::table('emps as e');

        if (! empty($rule->companies)) {
            $query->where(function ($w) use ($rule) {
                foreach ($rule->companies as $company) {
                    [$type, $id] = explode(':', $company);
                    $w->orWhere(fn ($c) => $c->where('e.company_type', $type)->where('e.company_id', (int) $id));
                }
            });
        }

        if ($rule->salary_below) {
            // A blank salary counts as below the limit.
            $query->where(function ($w) use ($rule) {
                $w->whereNull('e.gross_salary')->orWhere('e.gross_salary', '<', $rule->salary_below);
            });
        }

        if (! empty($rule->designation_ids)) {
            // The designation master has repeated names, so match every id sharing a chosen name.
            $names = DB::table('designations')->whereIn('id', $rule->designation_ids)->pluck('desig_name');
            $query->whereIn('e.designation_id', DB::table('designations')->whereIn('desig_name', $names)->select('id'));
        }

        return $query;
    }
}
