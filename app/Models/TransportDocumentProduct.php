<?php
namespace App\Models;

use App\Models\Invoice\Product\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportDocumentProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'transport_document_id',
        'product_id',
        'item_code',
        'description',
        'quantity_kg',
        'num_colli',
        'preparation_notes',
        'is_prepared',
        'batch_number',
        'expiration_date',
        'weight',
        'num_packages',
        'packaging_type',
        'departure_temperature',
        'notes',
        'status',
    ];

   
} 