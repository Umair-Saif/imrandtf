<?php

namespace App\Http\Controllers\Invoice\Export;

use App\Http\Controllers\Controller;
use App\Models\Invoice\UnloadOperation\UnloadOperation;
use App\Services\Invoice\Export\ProductExportService;
use App\Services\Invoice\Export\UnloadExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductExportController extends Controller
{

     protected ProductExportService $productService;
    protected UnloadExportService $unloadService; 
    
    public function __construct(ProductExportService $productService, UnloadExportService $unloadService)
    {
        $this->productService = $productService;
        $this->unloadService = $unloadService;
    }

    public function export()
    {
        return $this->productService->download(0);
    }

    public function unloadExport(): StreamedResponse
    {
        return $this->unloadService->download();
    }

//    public function unloadExport(): StreamedResponse
//     {
//         $fileName = 'unload_operations.csv';

//         $operations = UnloadOperation::with('unloader')->latest()->get();

//         $headers = [
//             "Content-type"        => "text/csv",
//             "Content-Disposition" => "attachment; filename={$fileName}",
//             "Pragma"              => "no-cache",
//             "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
//             "Expires"             => "0"
//         ];

//         $columns = [
//             'ID',
//             'Customer Name',
//             'Pallet ID',
//             'Batch ID',
//             'DDT Date',
//             'Number of Colli',
//             'Quantity (Kg)',
//             'Remaining Colli',
//             'Remaining Quantity (Kg)',
//             'Total Colli',
//             'Total Quantity (Kg)',
//         ];

//         $callback = function () use ($operations, $columns) {
//             $file = fopen('php://output', 'w');
//             fputcsv($file, $columns);

//             foreach ($operations as $row) {
//                 fputcsv($file, [
//                     $row->id,
//                     $row->unloader?->full_name ?? '-',
//                     $row->pallet_id,
//                     $row->batch_id,
//                     $row->ddt_date,
//                     $row->current_num_colli,
//                     $row->current_quantity_kg,
//                     $row->remaning_num_colli,
//                     $row->remaning_quantity_kg,
//                     $row->totall_num_colli,
//                     $row->totall_quantity_kg,
//                 ]);
//             }

//             fclose($file);
//         };

//         return response()->stream($callback, 200, $headers);
//     }

}
