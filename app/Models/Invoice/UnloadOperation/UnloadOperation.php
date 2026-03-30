<?php


namespace App\Models\Invoice\UnloadOperation;
use App\Models\Core\BaseModel;
use App\Models\Invoice\Product\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnloadOperation extends Model
{
    use HasFactory;

    protected $fillable = [
    
    'owner_of_goods',
   'customer_recipient_of_goods',
    'pallet_id',
    'batch_id',
    'ddt_of_exit',
    'ddt_date_text',
    'ddt_date',
    'current_num_colli',
    'current_quantity_kg',
    'remaning_num_colli',          
    'remaning_quantity_kg',    
    'totall_num_colli',
    'totall_quantity_kg',
];

public function product()
{
    return $this->belongsTo(Product::class, 'pallet_id', 'pallet_id');
}

 


public function unloader()
{
    return $this->belongsTo(User::class, 'unloaded_by');
}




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
