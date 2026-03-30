<?php

namespace App\Http\Controllers;

use App\Models\Invoice\Product\Product;
use App\Models\TransportDocument;
use App\Models\TransportDocumentProduct;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TransportDocumentController extends Controller
{
  
    public function index(Request $request)
{
    // dd( $request->all());
    $query = TransportDocument::query();

    if ($request->filled('client_id')) {
        $query->where('client_id', $request->client_id);
    }

    if ($request->filled('ddt_date')) {
        // since accessor/mutator expects d/m/Y
        try {
            $date = \Carbon\Carbon::createFromFormat('d/m/Y', $request->ddt_date)->format('Y-m-d');
            $query->whereDate('ddt_date', $date);
        } catch (\Exception $e) {
            // invalid date format, ignore or handle
        }
    }

    if ($request->filled('batch_number')) {
        $query->whereHas('products', function ($q) use ($request) {
            $q->where('batch_number', $request->batch_number);
        });
    }

    if ($request->filled('id')) {
        $query->where('id', $request->id);
    }

    return $query->latest()->get();
}


    public function getProducts($id)
    {
        $products = TransportDocumentProduct::where('transport_document_id', $id)->get();
        return response()->json(['products' => $products]);
    }




public function store(Request $request)
{
    $data = $request->validate([
        'client_id' => 'required|integer',
        'delivery_address' => 'required|string',
        'reason' => 'required|string',
        'warehouse_id' => 'required|integer',
        'notes' => 'nullable|string',
        'pdf_path' => 'nullable|string',
        'status' => 'nullable|string',
        'departure_temperature' => 'nullable|numeric',

        'ddt_number' => 'nullable|string',
        // 'ddt_date' => 'nullable|date',
         'ddt_date' => 'required|date_format:d/m/Y',
        'entry_ddt_references' => 'nullable|string',
        'product_type' => 'nullable|string',
        'pallet_number' => 'nullable|string',
        'format' => 'nullable|string',

        'products' => 'required|array',
        'products.*.product_id' => 'required|integer|exists:products,id',
        'products.*.item_code' => 'nullable|string',
        'products.*.description' => 'nullable|string',
        'products.*.quantity_kg' => 'required|numeric|min:0',
        'products.*.num_colli' => 'required|integer|min:0',
        'products.*.batch_number' => 'nullable|string',
        'products.*.expiration_date' => 'nullable|date',
        'products.*.weight' => 'nullable|numeric',
        'products.*.num_packages' => 'nullable|integer',
        'products.*.packaging_type' => 'nullable|string',
        'products.*.departure_temperature' => 'nullable|numeric',
        'products.*.notes' => 'nullable|string',
    ]);

    // dd($data);
    // if (!empty($data['ddt_date'])) {
    //     $data['ddt_date'] = \Carbon\Carbon::parse($data['ddt_date'])->format('Y-m-d');
    // }
//     if (!empty($data['ddt_date'])) {
//     $data['ddt_date'] = \Carbon\Carbon::createFromFormat('d/m/Y', $data['ddt_date'])->format('Y-m-d');
// }


    $doc = TransportDocument::create($data);

    foreach ($data['products'] as $product) {
        $dbProduct = Product::find($product['product_id']);

        if (!$dbProduct) {
            return response()->json(['message' => 'Product not found.'], 404);
        }

        $availableQuantityKg = $dbProduct->residual_quantity_kg ?? $dbProduct->quantity_kg;

        if ($product['quantity_kg'] > $availableQuantityKg) {
            return response()->json([
                'message' => "Product {$dbProduct->name}: requested quantity (Kg) exceeds available stock ({$availableQuantityKg})."
            ], 422);
        }

        if ($product['num_colli'] > $dbProduct->num_colli) {
            return response()->json([
                'message' => "Product {$dbProduct->name}: requested number of colli exceeds available stock ({$dbProduct->num_colli})."
            ], 422);
        }

        // Attach product to DDT
        $doc->products()->attach($product['product_id'], [
            'item_code' => $product['item_code'] ?? null,
            'description' => $product['description'] ?? null,
            'quantity_kg' => $product['quantity_kg'],
            'num_colli' => $product['num_colli'],
            'batch_number' => $product['batch_number'] ?? null,
            'expiration_date' => $product['expiration_date'] ?? null,
            'weight' => $product['weight'] ?? null,
            'num_packages' => $product['num_packages'] ?? null,
            'packaging_type' => $product['packaging_type'] ?? null,
            'departure_temperature' => $product['departure_temperature'] ?? null,
            'notes' => $product['notes'] ?? null,
        ]);

       
        $dbProduct->residual_quantity_kg = max(($dbProduct->residual_quantity_kg ?? $dbProduct->quantity_kg) - $product['quantity_kg'], 0);
        $dbProduct->num_colli -= $product['num_colli'];
        $dbProduct->save();

       
        \App\Models\Invoice\UnloadOperation\UnloadOperation::create([
            'owner_of_goods' => $data['client_id'],
            'customer_recipient_of_goods' => $data['delivery_address'],
            'pallet_id' => $product['product_id'],
            'batch_id' => $product['batch_number'] ?? null,
            'ddt_of_exit' => $data['ddt_number'],
            'ddt_date' => $data['ddt_date'],

            'current_num_colli' => $product['num_colli'],
            'current_quantity_kg' => $product['quantity_kg'],
            'remaning_num_colli' => $dbProduct->num_colli,
            'remaning_quantity_kg' => $dbProduct->residual_quantity_kg,
            'totall_num_colli' => $dbProduct->num_colli + $product['num_colli'],
            'totall_quantity_kg' => $dbProduct->residual_quantity_kg + $product['quantity_kg'],
        ]);
    }

    return response()->json($doc, 201);
}






    public function show($id)
    {
        return TransportDocument::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $doc = TransportDocument::findOrFail($id);
        $doc->update($request->all());
        return response()->json($doc);
    }

    public function destroy($id)
    {
        $doc = TransportDocument::findOrFail($id);
        $doc->delete();
        return response()->json(null, 204);
    }

    public function generatePdf($id)
    {
        // dd($id);
        // Eager load products (with all fields) and signatures for all workflow steps
        $doc = TransportDocument::with(['products', 'signatures'])->findOrFail($id);
        $products = $doc->products;
        $signatures = $doc->signatures ?? collect();
        // dd($signatures);
        $pdf = Pdf::loadView('pdfdata.transport_document', [
            'doc' => $doc,
            'products' => $products,
            'signatures' => $signatures,
        ]);
        $pdfPath = 'ddt/ddt_' . $doc->id . '_' . time() . '.pdf';
        Storage::disk('public')->put($pdfPath, $pdf->output());
        $doc->pdf_path = $pdfPath;
        $doc->save();
     

        return response()->json(['pdf_path' => $pdfPath], 200);
    }
}
