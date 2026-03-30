<?php

namespace App\Filters\Invoice\UnloadOperation;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;

class UnloadOperationFilter extends BaseFilter
{
  public function search($search = null): void
{
    $this->builder->when($search, fn(Builder $builder) =>
        $builder->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%$search%")
              ->orWhere('pallet_id', 'LIKE', "%$search%");
        })
    );
}

    
  

 
    public function palletId($id = null): void
    {
        $this->builder->when($id, fn(Builder $builder) => $builder->where('pallet_id', $id));
    }
} 