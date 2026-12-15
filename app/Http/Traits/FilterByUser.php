<?php

namespace App\Http\Traits;

use Illuminate\Database\Eloquent\Builder;

trait FilterByUser
{
    public static function bootFilterByUser(): void
    {
        static::addGlobalScope('filter_by_user', function (Builder $builder) {
            if (! auth()->check()) {
                return;
            }

            $role = auth()->user()->user_type ?? 'vendor';

            if ($role === 'vendor') {
                $builder->where('owner_id', auth()->id());
            }
            // admin sees all records
        });
    }
}
