<?php

namespace App\Http\Controllers;

use App\Http\Controllers\TransportDocumentController;
use Illuminate\Http\Request;
use App\Models\TransportDocument;
use App\Models\TransportDocumentProduct;
use App\Models\TransportDocumentSignature;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TransportWorkflowController extends Controller
{
    
    public function prepareGoods($id, Request $request)
    {
        
        $request->validate([
            'prepared_products' => 'required|array',
            'prepared_products.*.product_id' => 'required|integer|exists:transport_document_products,product_id',
            'prepared_products.*.notes' => 'nullable|string',
        ]);

        foreach ($request->prepared_products as $prep) {
            $product = \App\Models\TransportDocumentProduct::where('transport_document_id', $id)
                ->where('product_id', $prep['product_id'])
                ->first();

            if ($product) {
                $product->update([
                    'is_prepared' => true,
                    'preparation_notes' => $prep['notes'] ?? null,
                ]);
            }
        }

        // Optionally mark the whole document as prepared
        TransportDocument::where('id', $id)->update(['status' => 'prepared']);

        return response()->json(['message' => 'Goods marked as prepared successfully'], 200);
    }




    
    public function loadAndTransport($id, Request $request)
    {
        $request->validate([
            'departure_temperature' => 'nullable|numeric',
            'comments' => 'nullable|string',
            'driver_signature' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $doc = TransportDocument::findOrFail($id);
        $doc->status = 'in_transit';
        $doc->departure_temperature = $request->departure_temperature;
        $doc->notes = $request->comments;
        $doc->save();

        if ($request->hasFile('driver_signature')) {
            $signaturePath = $request->file('driver_signature')->store('signatures', 'public');

            \App\Models\TransportDocumentSignature::create([
                'transport_document_id' => $id,
                // 'user_id' => auth()->id(),
                'role' => 'driver',
                'signature_path' => $signaturePath,
                'signed_at' => now(),
                'notes' => $request->comments,
            ]);
        }

        return response()->json(['message' => 'Loaded and transported'], 200);
    }


    
    public function deliver($id, Request $request)
    {
        $request->validate([
            'delivered_products' => 'required|array',
            'delivered_products.*.product_id' => 'required|integer',
            'delivered_products.*.notes' => 'nullable|string',
            'recipient_signature' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'issues' => 'nullable|string',
        ]);

        foreach ($request->delivered_products as $del) {
            $product = \App\Models\TransportDocumentProduct::findOrFail($del['product_id']);
            $product->update([
                'status' => 'delivered',
                'notes' => $del['notes'] ?? null,
            ]);
        }

        $doc = \App\Models\TransportDocument::findOrFail($id);
        $doc->status = 'delivered';
        $doc->notes = $request->issues;
        $doc->save();

        if ($request->hasFile('recipient_signature')) {
            $signaturePath = $request->file('recipient_signature')->store('signatures', 'public');

            \App\Models\TransportDocumentSignature::create([
                'transport_document_id' => $id,
                'role' => 'recipient',
                'signature_path' => $signaturePath,
                'signed_at' => now(),
                'notes' => $request->issues,
            ]);
        }

        // Generate PDF after delivery is complete
        $controller = new TransportDocumentController();
        $controller->generatePdf($id);

        return response()->json(['message' => 'Delivered', 'pdf_path' => $doc->pdf_path], 200);
    }



    // Step 5: Archiving & History
    public function archive($id)
    {
        $doc = TransportDocument::findOrFail($id);
        $doc->status = 'archived';
        $doc->save();
        return response()->json(['message' => 'Archived'], 200);
    }

    // Upload and store a digital signature for a DDT
    public function uploadSignature($id, Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'role' => 'required|string',
            'signature' => 'required|file|mimes:png,jpg,jpeg',
            'notes' => 'nullable|string',
        ]);
        $file = $request->file('signature');
        $path = $file->store('signatures', 'public');
        $signature = TransportDocumentSignature::create([
            'transport_document_id' => $id,
            'user_id' => $request->user_id,
            'role' => $request->role,
            'signature_path' => $path,
            'signed_at' => now(),
            'notes' => $request->notes,
        ]);
        return response()->json($signature, 201);
    }

    public function printLabel(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);
        $product = \App\Models\TransportDocumentProduct::with('transportDocument')->findOrFail($request->product_id);
        $pdf = Pdf::loadView('pdf.label', ['product' => $product]);
        return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="label_' . $product->id . '.pdf"');
    }

    

    public function generatePdf($id)
{
    $doc = TransportDocument::with(['products', 'signatures'])->findOrFail($id);
    $products = $doc->products;
    $signatures = $doc->signatures ?? collect();

    $pdf = Pdf::loadView('pdfdata.transport_document', [
        'doc' => $doc,
        'products' => $products,
        'signatures' => $signatures,
    ]);

    $pdfPath = 'ddt/ddt_' . $doc->id . '_' . time() . '.pdf';

    // ✅ Saving to the 'public' disk
    Storage::disk('public')->put($pdfPath, $pdf->output());

    $doc->pdf_path = $pdfPath;
    $doc->save();

    return response()->json(['pdf_path' => $pdfPath], 200);
}

   

}
