<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (Auth::hasUser()) {
            $user = Auth::user();
            
            // System Admin can see everything
            if ($user->role === 'system_admin') {
                return;
            }

            // Others only see their company data
            if ($user->company_id) {
                $builder->where($model->getTable() . '.company_id', $user->company_id);
            } else {
                // If user has no company_id and is not system_admin, they should see nothing or only non-tenant data
                // For this system, we'll assume they see nothing to be safe
                $builder->where($model->getTable() . '.company_id', 0);
            }
        }
    }
}
