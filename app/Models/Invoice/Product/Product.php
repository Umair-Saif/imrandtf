<?php

namespace App\Models\Invoice\Product;

use App\Models\Core\BaseModel;
use App\Models\Invoice\Category\Category;
use App\Models\Invoice\Unit\Unit;
use App\Models\Invoice\UnloadOperation\UnloadOperation;
use App\Models\TransportDocument;
use App\Models\TransportDocumentProduct;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends BaseModel
{
    use HasFactory;

    protected $fillable = [
    'name',
    'price',
    'code',
    'unit_id',
    'category_id',
    'description',
    'net_weight',
    'gross_weight',
    'ddt_date_text',
    'batch_number',
    'expiration_date',
    'packaging_type',
    'transport_temperature',
    'origin_certifications',
    'special_notes',
    'owner_of_goods',
    'owner_goods',
    'ddt_entry',
    'ddt_of_entry',
    'ddt_date',
    'warehouse',
    'warehouse_depot',
    'reference_item',
    'temperature',
    'unit_of_measure',
    'quantity_kg',
    'residual_quantity_kg',
    'num_colli',
    'format',
    'pallet_id',
    'id_pallet',
    'product_description',
    'batch_id',
];


    protected $casts = [
        'unit_id' => 'int',
        'category_id' => 'int',
        'price' => 'double',
        'net_weight' => 'double',
        'gross_weight' => 'double',
        'quantity_kg' => 'double',
        'residual_quantity_kg' => 'double',
         'expiration_date' => 'date',
         'ddt_date'        => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

public function transportDocuments()
{
    return $this->belongsToMany(TransportDocument::class, 'transport_document_products')
        ->withPivot([
            'item_code',
            'description',
            'quantity_kg',
            'num_colli',
            'batch_number',
            'preparation_notes',
            'is_prepared',
            'expiration_date',
            'weight',
            'num_packages',
            'packaging_type',
            'departure_temperature',
            'notes'
        ])
        ->withTimestamps();
}

public function availableQuantityKg()
{
    return $this->residual_quantity_kg ?? $this->quantity_kg ?? 0;
}

public function availableNumColli()
{
    return $this->num_colli ?? 0;
}
public function unloads()
{
    return $this->hasMany(UnloadOperation::class, 'pallet_id', 'pallet_id');
}

public function getExpirationDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function setExpirationDateAttribute($value)
    {
        $this->attributes['expiration_date'] = $value
            ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d')
            : null;
    }

    // --- Accessor for ddt_date ---
    public function getDdtDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format('d/m/Y') : null;
    }

    public function setDdtDateAttribute($value)
    {
        $this->attributes['ddt_date'] = $value
            ? Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d')
            : null;
    }



}
