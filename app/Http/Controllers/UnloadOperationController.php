<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransportDocument;
use App\Models\TransportDocumentProduct;

class UnloadOperationController extends Controller
{
    public function index(Request $request)
    {
        $palletId = $request->query('pallet_id') ?? $request->query('pallet_number') ?? $request->query('search');

        if (!$palletId) {
            return response()->json([]);
        }

        // Find all DDTs for this pallet
        $ddts = TransportDocument::query()
            ->where('pallet_number', $palletId)
            ->get();

        if ($ddts->isEmpty()) {
            return response()->json([]);
        }

        $ddtIds = $ddts->pluck('id');

        // Fetch all products for these DDTs
        $products = TransportDocumentProduct::query()
            ->whereIn('transport_document_id', $ddtIds)
            ->get();

        // Totals for the pallet across all documents
        $totalQuantityKg = (float) $products->sum('quantity_kg');
        $totalNumColli   = (int) $products->sum('num_colli');

        // Delivered amounts (based on optional status column if present)
        $deliveredQuantityKg = (float) $products->where('status', 'delivered')->sum('quantity_kg');
        $deliveredNumColli   = (int) $products->where('status', 'delivered')->sum('num_colli');

        $remainingQuantityKg = max(0, $totalQuantityKg - $deliveredQuantityKg);
        $remainingNumColli   = max(0, $totalNumColli - $deliveredNumColli);

        // Build rows to match UnloadOperationList.vue columns
        $rows = [];
        foreach ($ddts as $doc) {
            $docProducts = $products->where('transport_document_id', $doc->id);

            $currentQuantityKg = (float) $docProducts->sum('quantity_kg');
            $currentNumColli   = (int) $docProducts->sum('num_colli');

            // For display, pick first product batch if exists; real UI may show per-product rows
            $firstProduct = $docProducts->first();

            $rows[] = [
                'id' => $doc->id,
                'owner_of_goods' => $doc->client_id, // Replace with customer name if relation exists
                'customer_recipient_of_goods' => $doc->client_id, // Placeholder; depends on your schema
                'pallet_id' => $doc->pallet_number,
                'batch_id' => $firstProduct?->batch_number,
                'ddt_of_exit' => $doc->ddt_number ?? null,
                'ddt_date' => $doc->ddt_date ?? null,
                'current_num_colli' => $currentNumColli,
                'current_quantity_kg' => $currentQuantityKg,
                'remaning_num_colli' => $remainingNumColli,
                'remaning_quantity_kg' => $remainingQuantityKg,
                'totall_num_colli' => $totalNumColli,
                'totall_quantity_kg' => $totalQuantityKg,
            ];
        }

        return response()->json($rows);
    }
}


