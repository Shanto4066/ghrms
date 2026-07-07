<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class RoleScope
{
    public static function isSystemAdmin(?int $roleId): bool
    {
        if ($roleId === null) {
            return false;
        }

        return in_array($roleId, config('hr_access.system_admin_roles', []), true);
    }

    public static function isHeadOffice(?int $roleId): bool
    {
        if ($roleId === null) {
            return false;
        }

        return in_array($roleId, config('hr_access.head_office_roles', []), true);
    }

    public static function rolesOnCreate(?int $roleId): array
    {
        return [(int) $roleId];
    }

    public static function uniqueWithinRoleScope(
        string $table,
        string $column,
        ?int $roleId,
        ?int $ignoreId = null
    ): Unique {
        $rule = Rule::unique($table, $column);

        if ($ignoreId !== null) {
            $rule->ignore($ignoreId);
        }

        if (! self::isSystemAdmin($roleId)) {
            $rule->where(function ($query) use ($roleId) {
                $query->whereJsonContains('roles', (int) $roleId);
            });
        }

        return $rule;
    }

    public static function applyVisibleToRole(Builder $query, ?int $roleId, string $column = 'roles'): Builder
    {
        if (self::isSystemAdmin($roleId)) {
            return $query;
        }

        if ($roleId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereJsonContains($column, (int) $roleId);
    }

    public static function getVisibleRecords(
        string $modelClass,
        ?int $roleId,
        array $includeIds = [],
        array $where = [],
        string $orderBy = 'id',
        string $direction = 'DESC'
    ): Collection {
        /** @var Builder $query */
        $query = $modelClass::query();

        foreach ($where as $column => $value) {
            $query->where($column, $value);
        }

        $includeIds = array_values(array_filter(array_map('intval', $includeIds)));

        if (! self::isSystemAdmin($roleId)) {
            $query->where(function (Builder $inner) use ($roleId, $includeIds) {
                if ($roleId !== null) {
                    $inner->whereJsonContains('roles', (int) $roleId);
                } else {
                    $inner->whereRaw('1 = 0');
                }

                if (! empty($includeIds)) {
                    $inner->orWhereIn('id', $includeIds);
                }
            });
        }

        return $query->orderBy($orderBy, $direction)->get();
    }

    public static function findVisibleOrFail(string $modelClass, int $id, ?int $roleId): Model
    {
        /** @var Model $model */
        $model = $modelClass::query()->findOrFail($id);

        if (self::isSystemAdmin($roleId)) {
            return $model;
        }

        $roles = $model->roles ?? [];

        if (! in_array((int) $roleId, array_map('intval', $roles), true)) {
            abort(404);
        }

        return $model;
    }
}
