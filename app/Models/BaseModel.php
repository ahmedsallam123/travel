<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class BaseModel extends Model
{



    protected static function booted()
    {
        static::addGlobalScope('status', function ($builder) {
            if (request('apply_scope') && Schema::hasColumn($builder->getModel()->getTable(), 'status')) {
                $builder->where('status', 1);
            }
        });

        //order by created_at
        static::addGlobalScope('order', function ($builder) {
            $builder->orderBy('created_at', 'desc');
        });
    }

    public function apply()
    {
        request()->merge(['apply_scope' => true]);
        return $this;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
