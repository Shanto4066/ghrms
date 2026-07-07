<?php

namespace App\Traits;

use App\Support\RoleScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

trait HasRoleVisibility
{
    public function scopeVisibleToUser(Builder $query, ?int $roleId): Builder
    {
        return RoleScope::applyVisibleToRole($query, $roleId);
    }

    public static function forCurrentUser(): Builder
    {
        return static::query()->visibleToUser(Auth::user()?->role_id);
    }

    public static function visibleForCurrentUserIncluding(array $includeIds = [], array $where = []): Collection
    {
        return RoleScope::getVisibleRecords(
            static::class,
            Auth::user()?->role_id,
            $includeIds,
            $where
        );
    }
}
