<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportDocumentSignature extends Model
{

    use HasFactory;

    protected $table = 'transport_document_signatures';

    protected $fillable = [
        'transport_document_id',
        
        'user_id',
        'role', // driver, recipient, etc.
        'signature_path',
        'signed_at',
        'notes',
    ];

    public function transportDocument()
    {
        return $this->belongsTo(TransportDocument::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 