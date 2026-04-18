<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::creating(function ($model) {
            if (empty($model->tenant_id) && Auth::check()) {
                $model->tenant_id = Auth::user()->shop_id;
            }
        });
    }

    public function scopeForTenant(Builder $query, $tenantId = null): Builder
    {
        $tenantId ??= Auth::check() ? Auth::user()->shop_id : null;

        return $query->when($tenantId, fn ($query) => $query->where('tenant_id', $tenantId));
    }
}
