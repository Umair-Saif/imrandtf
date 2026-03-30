<?php

namespace App\Http\Controllers;

use App\Models\TransportDocumentProduct;
use Illuminate\Http\Request;

class TransportDocumentProductController extends Controller
{
    public function index(Request $request)
{
    $ddtId = $request->query('transport_document_id');

    if (!$ddtId) {
        return response()->json(['message' => 'transport_document_id is required'], 400);
    }

    $products = TransportDocumentProduct::where('transport_document_id', $ddtId)->get();

    return response()->json($products);
}

    public function store(Request $request)
    {
        
    
        $validated = $request->validate([
            'transport_document_id' => 'required|exists:transport_documents,id',
            'product_id' => 'required|exists:products,id',
            'item_code' => 'nullable|string',
            'description' => 'nullable|string',
            'quantity' => 'required|numeric',
            'batch_number' => 'nullable|string',
            'expiration_date' => 'nullable|date',
            'weight' => 'nullable|numeric',
            'num_packages' => 'nullable|integer',
            'packaging_type' => 'nullable|string',
            'departure_temperature' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $product = \App\Models\TransportDocumentProduct::create($validated);

        return response()->json($product, 201);
    }
}
