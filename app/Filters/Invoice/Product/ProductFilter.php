<?php

namespace App\Filters\Invoice\Product;

use App\Filters\BaseFilter;
use App\Filters\Invoice\Traits\CategoryFilterTrait;
use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends BaseFilter
{
    use CategoryFilterTrait;

    public function search($search = null): void
{
    $this->builder->when($search, function (Builder $builder) use ($search) {
        $builder->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('pallet_id', 'LIKE', "%{$search}%")
                  ->orWhere('batch_number', 'LIKE', "%{$search}%");
        });
    });
}


    public function unit($ids = null): void
    {
        $unit = explode(',', $ids);

        $this->builder->when($ids, fn(Builder $query) => $query->whereHas('unit', fn(Builder $query) => $query->whereIn('unit_id', $unit)));
    }

    public function brand($ids = null): void
    {
        $brand = explode(',', $ids);

        $this->builder->when($ids, fn(Builder $query) => $query->whereHas('brand', fn(Builder $query) => $query->whereIn('brand_id', $brand)));
    }



public function palletId($id = null): void
{
    
    $this->builder->when($id, fn($query) =>
        $query->where('pallet_id', 'LIKE', "%$id%")
    );
}

public function batchId($batchId = null): void
{
    $this->builder->when($batchId, function (Builder $query) use ($batchId) {
        $query->where('batch_number', 'LIKE', "%{$batchId}%");
    });
}



}
