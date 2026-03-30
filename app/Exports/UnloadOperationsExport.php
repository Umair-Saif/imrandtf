<?php

namespace App\Exports;

use App\Models\Invoice\UnloadOperation\UnloadOperation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UnloadOperationsExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = UnloadOperation::query();

        // same filters as index()
        $query->when($this->request->search, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('id', 'like', "%{$search}%")
                    ->orWhere('pallet_id', 'like', "%{$search}%")
                    ->orWhere('branch_id', 'like', "%{$search}%");
            });
        });

        $query->when($this->request->pallet_id, fn($q, $palletId) =>
            $q->where('pallet_id', 'like', "%{$palletId}%")
        );

        $query->when($this->request->pallets, function ($q, $pallets) {
            $ids = explode(',', $pallets);
            $q->where(function ($sub) use ($ids) {
                foreach ($ids as $id) {
                    $sub->orWhere('pallet_id', 'like', "%{$id}%");
                }
            });
        });

        $query->when($this->request->branch_id, fn($q, $branchId) =>
            $q->where('branch_id', 'like', "%{$branchId}%")
        );

        return $query->get([
            'id',
            'pallet_id',
            'branch_id',
            'batch_id',
            'ddt_date',
            'current_num_colli',
            'current_quantity_kg',
            'remaning_num_colli',
            'remaning_quantity_kg',
            'totall_num_colli',
            'totall_quantity_kg',
            'unloaded_by',
        ]);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Pallet ID',
            'Branch ID',
            'Batch ID',
            'DDT Date',
            'Current Colli',
            'Current Qty (Kg)',
            'Remaining Colli',
            'Remaining Qty (Kg)',
            'Total Colli',
            'Total Qty (Kg)',
            'Unloaded By',
        ];
    }
}

