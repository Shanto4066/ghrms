<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class PimScope
{
    public static function isUnrestricted(?int $roleId): bool
    {
        return RoleScope::isSystemAdmin($roleId) || self::getRestrictions($roleId) === null;
    }

    public static function getRestrictions(?int $roleId): ?array
    {
        if ($roleId === null || RoleScope::isSystemAdmin($roleId)) {
            return null;
        }

        $restrictions = config("hr_access.pim_restrictions.{$roleId}");

        return is_array($restrictions) ? $restrictions : null;
    }

    public static function allowedCompanyTypes(?int $roleId): ?array
    {
        $restrictions = self::getRestrictions($roleId);

        return $restrictions['company_types'] ?? null;
    }

    public static function allowedCompanyIds(?int $roleId, string $companyType): ?array
    {
        $restrictions = self::getRestrictions($roleId);

        if ($restrictions === null) {
            return null;
        }

        $companies = $restrictions['companies'][$companyType] ?? [];

        return array_values(array_map('intval', $companies));
    }

    public static function allowedAssignableRoleIds(?int $roleId): ?array
    {
        $restrictions = self::getRestrictions($roleId);

        if ($restrictions === null) {
            return null;
        }

        return array_values(array_map('intval', $restrictions['assignable_roles'] ?? []));
    }

    public static function defaultsForNewEmployee(?int $roleId): ?array
    {
        $restrictions = self::getRestrictions($roleId);

        if ($restrictions === null) {
            return null;
        }

        $companyTypes = $restrictions['company_types'] ?? [];

        if (count($companyTypes) !== 1) {
            return null;
        }

        $companyType = $companyTypes[0];
        $companyIds = self::allowedCompanyIds($roleId, $companyType);

        if ($companyIds === null || count($companyIds) !== 1) {
            return ['company_type' => $companyType];
        }

        return [
            'company_type' => $companyType,
            'company_id' => $companyIds[0],
        ];
    }

    public static function canAccessEmployee(?int $roleId, ?string $companyType, ?int $companyId): bool
    {
        if (self::isUnrestricted($roleId)) {
            return true;
        }

        $allowedTypes = self::allowedCompanyTypes($roleId) ?? [];

        if (! $companyType || ! in_array($companyType, $allowedTypes, true)) {
            return false;
        }

        $allowedIds = self::allowedCompanyIds($roleId, $companyType);

        if ($allowedIds === null || $allowedIds === []) {
            return true;
        }

        return in_array((int) $companyId, $allowedIds, true);
    }

    public static function assertCanAccessEmployee(?int $roleId, ?string $companyType, ?int $companyId): void
    {
        if (! self::canAccessEmployee($roleId, $companyType, $companyId)) {
            abort(404);
        }
    }

    public static function applyToEmployeeQuery(
        Builder $query,
        ?int $roleId,
        string $companyTypeColumn = 'company_type',
        string $companyIdColumn = 'company_id'
    ): Builder {
        $restrictions = self::getRestrictions($roleId);

        if ($restrictions === null) {
            return $query;
        }

        $companyTypes = $restrictions['company_types'] ?? [];
        $companies = $restrictions['companies'] ?? [];

        return $query->where(function (Builder $outer) use ($companyTypes, $companies, $companyTypeColumn, $companyIdColumn) {
            foreach ($companyTypes as $type) {
                $ids = array_values(array_map('intval', $companies[$type] ?? []));

                $outer->orWhere(function (Builder $inner) use ($type, $ids, $companyTypeColumn, $companyIdColumn) {
                    $inner->where($companyTypeColumn, $type);

                    if (! empty($ids)) {
                        $inner->whereIn($companyIdColumn, $ids);
                    }
                });
            }
        });
    }

    public static function filterRoles(EloquentCollection $roles, ?int $roleId): EloquentCollection
    {
        $allowedRoleIds = self::allowedAssignableRoleIds($roleId);

        if ($allowedRoleIds === null) {
            return $roles;
        }

        return $roles->whereIn('id', $allowedRoleIds)->values();
    }

    public static function filterCompanies(iterable $companies, string $companyType, ?int $roleId): Collection
    {
        $collection = $companies instanceof Collection
            ? $companies
            : collect($companies);

        $allowedIds = self::allowedCompanyIds($roleId, $companyType);

        if ($allowedIds === null) {
            return $collection->values();
        }

        return $collection
            ->filter(fn($company) => in_array((int) $company->id, $allowedIds, true))
            ->values();
    }

    public static function validateEmployeeGeneral(
        Request $request,
        ?int $roleId,
        ?string $currentCompanyType = null,
        ?int $currentCompanyId = null,
        ?int $currentRoleId = null
    ): void {
        $restrictions = self::getRestrictions($roleId);

        if ($restrictions === null) {
            return;
        }

        $companyType = $request->input('company_type');
        $companyId = (int) $request->input('company_id');
        $assignRoleId = (int) $request->input('role_id');

        $allowedCompanyTypes = $restrictions['company_types'] ?? [];

        if (
            $companyType
            && ! in_array($companyType, $allowedCompanyTypes, true)
            && $companyType !== $currentCompanyType
        ) {
            throw ValidationException::withMessages([
                'company_type' => 'Selected company type is not allowed for your role.',
            ]);
        }

        $allowedCompanyIds = self::allowedCompanyIds($roleId, (string) $companyType) ?? [];

        if (
            $companyId
            && ! empty($allowedCompanyIds)
            && ! in_array($companyId, $allowedCompanyIds, true)
            && $companyId !== (int) $currentCompanyId
        ) {
            throw ValidationException::withMessages([
                'company_id' => 'Selected company is not allowed for your role.',
            ]);
        }

        $allowedRoleIds = self::allowedAssignableRoleIds($roleId) ?? [];

        if (
            $assignRoleId
            && ! empty($allowedRoleIds)
            && ! in_array($assignRoleId, $allowedRoleIds, true)
            && $assignRoleId !== (int) $currentRoleId
        ) {
            throw ValidationException::withMessages([
                'role_id' => 'Selected role is not allowed for your role.',
            ]);
        }
    }
}
