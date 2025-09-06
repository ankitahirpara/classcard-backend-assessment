<?php
namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    public static function bootBelongsToTenant()
    {
        // Apply global scope for tenant filtering
        static::addGlobalScope('tenant_id', function (Builder $builder) {
            $builder->where($builder->getModel()->getTable().'.tenant_id', tenantId());
        });

        // Automatically assign tenant_id on create
        static::creating(function ($model) {
            $model->tenant_id = tenantId() ?? $model->tenant_id;
        });
    }
}
