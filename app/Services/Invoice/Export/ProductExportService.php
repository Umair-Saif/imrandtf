<?php

namespace App\Services\Invoice\Export;

use App\Models\Invoice\Product\Product;
use App\Services\BaseService;
use Maatwebsite\Excel\Facades\Excel;

class ProductExportService extends BaseService
{
    public function __construct(Product $model)
    {
        $this->model = $model;
    }


    public function download($batch = 0): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {

        $exportCount = config('excel.exports.chunk_size');
        $skip = ($exportCount * $batch) - $exportCount;
        $data = $this->mapper();

        $relations = [
            'category:id,name',
            'unit:id,name'
        ];

        $products = getChunk($skip, $exportCount, $this->model, $data, $relations);


        $title = 'Product Export';

        return Excel::download(export_builder(
            $products,
            $this->getHeadings(),
            $title
        ), "$title-$batch.xlsx"
        );
    }

    private function getHeadings(): array
    {
        return [
            'Name',
            'Pallet id',
             'Description',
             'Owner Goods',
             'Batch id',
             'Expiry Date',
             'Quantity kg',
             'Residual Quantity kg',
             'No. Colli',
             'DDt Entry',
             'Warehouse',
        ];
    }

    private function mapper(): \Closure
    {
        return fn($product) => [
            'name' => $product->name,
            'pallet_id' => $product->pallet_id,
            'description' => $product->description,
            'owner_goods' => $product->owner_goods,
            'batch_id' => $product->batch_id,
            'expiry_date' => $product->expiry_date,
            'quantity_kg' => $product->quantity_kg,
            'residual_quantity_kg' => $product->residual_quantity_kg,
            'num_colli' => $product->num_colli,
            'ddt_entry' => $product->ddt_entry,
            'warehouse' => $product->warehouse,
            
            // 'price' => $product->price,
            // 'code' => $product->code,
            // 'category_id' => $product->category ? $product->category->name : '',
            // 'unit_id' => $product->unit ? $product->unit->name : '',
            
        ];
    }

    
}
