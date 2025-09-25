<?php

namespace App\Trait;

use Illuminate\Database\Eloquent\Builder;

trait SearchTrait
{
    public function scopeSearch(Builder $query, $search = [])
    {
        foreach ($search as $key => $value) {

            if (!is_null($value)) {
                $query->where($key, 'LIKE', "%{$value}%");
            }
        }
        return $query;
    }

}
