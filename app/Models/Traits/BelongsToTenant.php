<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $user = auth()->user();
            if ($user && $builder->getModel()->isTenantScoped()) {
                $builder->where($builder->getModel()->getTable() . '.tenant_id', $user->tenant_id);
            }
        });

        static::creating(function ($model) {
            $user = auth()->user();
            if ($user && $model->isTenantScoped() && empty($model->tenant_id)) {
                $model->tenant_id = $user->tenant_id;
            }
        });
    }

    public function isTenantScoped(): bool
    {
        return property_exists($this, 'tenantScoped') ? $this->tenantScoped : false;
    }
}

