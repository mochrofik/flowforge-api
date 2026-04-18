<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    protected static function booted()
    {
        // Otomatis nambah tenant_id saat create data
        static::creating(function ($model) {
            if (empty($model->tenant_id) && Auth::user()->tenant_id) {
            }
        });

        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Auth::check()) {
                $builder->where('tenant_id', Auth::user()->tenant_id);
            }
        });
    }
}
