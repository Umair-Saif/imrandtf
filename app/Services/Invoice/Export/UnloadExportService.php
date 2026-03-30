<?php

namespace App\Services\Invoice\Export;

use App\Models\Invoice\UnloadOperation\UnloadOperation;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UnloadExportService
{
    // public function download(): StreamedResponse
    // {
    //     $fileName = 'unload_operations.csv';

    //     $operations = UnloadOperation::with('unloader')->latest()->get();

    //     $headers = [
    //         "Content-type"        => "text/csv",
    //         "Content-Disposition" => "attachment; filename={$fileName}",
    //         "Pragma"              => "no-cache",
    //         "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
    //         "Expires"             => "0"
    //     ];

    //     $columns = [
    //         'ID',
    //         'Customer Name',
    //         'Owner of Goods',
    //         'Customer Recipient of Goods',
    //         'Pallet ID',
    //         'Batch ID',
    //         'DDT Date',
    //         'Number of Colli',
    //         'Quantity (Kg)',
    //         'Remaining Colli',
    //         'Remaining Quantity (Kg)',
    //         'Total Colli',
    //         'Total Quantity (Kg)',
    //     ];

    //     $callback = function () use ($operations, $columns) {
    //         $file = fopen('php://output', 'w');
    //         fputcsv($file, $columns);

    //         foreach ($operations as $row) {
    //             fputcsv($file, [
    //                 $row->id,
    //                 $row->unloader?->full_name ?? '-',
    //                 $row->owner_of_goods,
    //                 $row->customer_recipient_of_goods,
    //                 $row->pallet_id,
    //                 $row->batch_id,
    //                 $row->ddt_date,
    //                 $row->current_num_colli,
    //                 $row->current_quantity_kg,
    //                 $row->remaning_num_colli,
    //                 $row->remaning_quantity_kg,
    //                 $row->totall_num_colli,
    //                 $row->totall_quantity_kg,
    //             ]);
    //         }

    //         fclose($file);
    //     };

    //     return response()->stream($callback, 200, $headers);
    // }

    public function download(): StreamedResponse
    {
        $fileName = 'unload_operations.csv';

        // Apply the same filters/search as in index()
        $query = UnloadOperation::with('unloader');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('pallet_id', 'like', "%{$search}%")
                    ->orWhere('batch_id', 'like', "%{$search}%")
                    ->orWhere('owner_of_goods', 'like', "%{$search}%")
                    ->orWhere('customer_recipient_of_goods', 'like', "%{$search}%")
                    ->orWhereHas('unloader', function ($uq) use ($search) {
                        $uq->where('first_name', 'like', "%{$search}%")
                           ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        $operations = $query
            ->orderBy('id', request('orderBy', 'desc'))
            ->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'ID',
            'Customer Name',
            'Owner of Goods',
            'Customer Recipient of Goods',
            'Pallet ID',
            'Batch ID',
            'DDT Date',
            'Number of Colli',
            'Quantity (Kg)',
            'Remaining Colli',
            'Remaining Quantity (Kg)',
            'Total Colli',
            'Total Quantity (Kg)',
        ];

        $callback = function () use ($operations, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($operations as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->unloader?->full_name ?? '-',
                    $row->owner_of_goods,
                    $row->customer_recipient_of_goods,
                    $row->pallet_id,
                    $row->batch_id,
                    $row->ddt_date,
                    $row->current_num_colli,
                    $row->current_quantity_kg,
                    $row->remaning_num_colli,
                    $row->remaning_quantity_kg,
                    $row->totall_num_colli,
                    $row->totall_quantity_kg,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
