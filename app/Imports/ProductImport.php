<?php

namespace App\Imports;

use App\Models\Invoice\Product\Product;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ProductImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;


    public function model(array $row): void
    {
        $palletId = $this->getValue($row, ['id_pallet', 'pallet_id']);
        $referenceItem = $this->getValue($row, ['reference_item']);
        $productDescription = $this->getValue($row, ['product_description', 'description']);
        $quantityKg = $this->getNumericValue($this->getValue($row, ['quantity_kg']));
        $batchId = $this->getValue($row, ['batch_id', 'batch_number']);
        $ownerGoods = $this->getValue($row, ['owner_goods', 'owner_of_goods']);
        $expirationDate = $this->normalizeDate($this->getValue($row, ['expiration_date']));
        $ddtOfEntry = $this->getValue($row, ['ddt_of_entry', 'ddt_entry']);
        $ddtDate = $this->normalizeDate($this->getValue($row, ['ddt_date']));
        $warehouseDepot = $this->getValue($row, ['warehouse_depot', 'warehouse']);

        Product::query()->create([
            'name' => $this->buildGeneratedName($referenceItem, $productDescription, $palletId),
            'description' => $productDescription,
            'product_description' => $productDescription,
            'id_pallet' => $palletId,
            'pallet_id' => $palletId,
            'reference_item' => $referenceItem,
            'quantity_kg' => $quantityKg,
            'residual_quantity_kg' => $quantityKg,
            'batch_id' => $batchId,
            'batch_number' => $batchId,
            'owner_goods' => $ownerGoods,
            'owner_of_goods' => $ownerGoods,
            'expiration_date' => $expirationDate,
            'ddt_of_entry' => $ddtOfEntry,
            'ddt_entry' => $ddtOfEntry,
            'ddt_date' => $ddtDate,
            'warehouse_depot' => $warehouseDepot,
            'warehouse' => $warehouseDepot,
        ]);
    }

    public function chunkSize(): int
    {
        return 1000;
    }


    public function batchSize(): int
    {
        return 1000;
    }

    public array $requiredHeading = [
        'id_pallet',
        'reference_item',
        'product_description',
        'quantity_kg',
        'batch_id',
        'owner_goods',
        'expiration_date',
        'ddt_of_entry',
        'ddt_date',
        'warehouse_depot',
    ];

    public function rules(): array
    {
        return [];
    }

    private function getValue(array $row, array $keys): mixed
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== '') {
                return $row[$key];
            }
        }

        return null;
    }

    private function getNumericValue(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = str_replace([' ', ','], ['', '.'], (string) $value);

        return is_numeric($normalized) ? (float) $normalized : null;
    }

    private function normalizeDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return ExcelDate::excelToDateTimeObject($value)->format('d/m/Y');
        }

        $value = trim((string) $value);

        foreach (['d/m/Y', 'd-m-Y', 'Y-m-d', 'm/d/Y'] as $format) {
            $date = \DateTime::createFromFormat($format, $value);
            if ($date instanceof \DateTime) {
                return $date->format('d/m/Y');
            }
        }

        return $value;
    }

    private function buildGeneratedName(?string $referenceItem, ?string $description, ?string $palletId): string
    {
        foreach ([$referenceItem, $description, $palletId] as $value) {
            if ($value !== null && trim($value) !== '') {
                return trim($value);
            }
        }

        return 'Imported product';
    }
}
