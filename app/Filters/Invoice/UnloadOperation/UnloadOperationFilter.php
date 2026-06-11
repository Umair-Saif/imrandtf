<?php

namespace App\Filters\Invoice\UnloadOperation;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;

class UnloadOperationFilter extends BaseFilter
{
    public function search($search = null): void
    {
        $this->builder->when($search, function (Builder $builder) use ($search) {
            $builder->where(function ($query) use ($search) {
                $query->where('id', 'like', "%{$search}%")
                    ->orWhere('pallet_id', 'like', "%{$search}%")
                    ->orWhere('batch_id', 'like', "%{$search}%")
                    ->orWhere('owner_of_goods', 'like', "%{$search}%")
                    ->orWhere('customer_recipient_of_goods', 'like', "%{$search}%")
                    ->orWhereHas('unloader', function ($unloaderQuery) use ($search) {
                        $unloaderQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        });
    }

    public function palletId($id = null): void
    {
        $this->builder->when($id, fn(Builder $builder) => $builder->where('pallet_id', $id));
    }

    public function batchId($id = null): void
    {
        $this->builder->when($id, fn(Builder $builder) => $builder->where('batch_id', $id));
    }
}
