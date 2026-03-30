<?php
namespace App\Models;

use App\Models\Invoice\Product\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
     
        'delivery_address',
        'reason',
        'warehouse_id',
        'notes',
        'pdf_path',
        'status',
        'departure_temperature',
         'ddt_number',
  'ddt_date',
  'entry_ddt_references',
  'product_type',
  'pallet_number',
  'format',
    ];

    public function transportDocument()
    {
        return $this->belongsTo(TransportDocument::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
   public function products()
{
    return $this->belongsToMany(Product::class, 'transport_document_products')
        ->withPivot([
            'item_code',
            'description',
            'quantity_kg',
            'num_colli',
            
            
            'batch_number',
            'expiration_date',
            'weight',
            'num_packages',
            'packaging_type',
            'departure_temperature',
            'notes'
        ])
        ->withTimestamps();
}

  public function signatures()
{
    return $this->hasMany(TransportDocumentSignature::class, 'transport_document_id', 'id');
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