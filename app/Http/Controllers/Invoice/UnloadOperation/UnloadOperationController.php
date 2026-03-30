<?php

namespace App\Http\Controllers\Invoice\UnloadOperation;

use App\Filters\Invoice\UnloadOperation\UnloadOperationFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\UnloadOperation\UnloadOperationRequest;
use App\Models\Invoice\Product\Product;
use App\Models\Invoice\UnloadOperation\UnloadOperation;
use Illuminate\Support\Facades\DB;

class UnloadOperationController extends Controller
{
    public function __construct(UnloadOperationFilter $filter)
    {
        $this->filter = $filter;
    }

    public function index()
    {
        $query = UnloadOperation::with('unloader');

        $query->when(request('search'), function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('id', 'like', "%{$search}%")
                    ->orWhere('pallet_id', 'like', "%{$search}%")
                    ->orWhere('batch_id', 'like', "%{$search}%")
                    ->orWhere('owner_of_goods', 'like', "%{$search}%")
                    ->orWhere('customer_recipient_of_goods', 'like', "%{$search}%")
                    ->orWhereHas('unloader', function ($uq) use ($search) {
                        $uq->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        });

        return $query
            ->orderBy('id', request('orderBy', 'desc'))
            ->paginate(request('per_page', 10))
            ->through(function ($row) {
                return [
                    'id' => $row->id,
                    'unloaded_by' => $row->unloader?->full_name ?? '-',
                    'owner_of_goods' => $row->owner_of_goods,
                    'customer_recipient_of_goods' => $row->customer_recipient_of_goods,
                    'pallet_id' => $row->pallet_id,
                    'batch_id' => $row->batch_id,
                    'ddt_of_exit' => $row->ddt_of_exit,
                    'ddt_date' => $row->ddt_date,
                    'current_num_colli' => $row->current_num_colli,
                    'current_quantity_kg' => $row->current_quantity_kg,
                    'remaning_num_colli' => $row->remaning_num_colli,
                    'remaning_quantity_kg' => $row->remaning_quantity_kg,
                    'totall_num_colli' => $row->totall_num_colli,
                    'totall_quantity_kg' => $row->totall_quantity_kg,
                ];
            });
    }

    public function store(UnloadOperationRequest $request)
    {
        $product = Product::where('pallet_id', $request->pallet_id)->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found.'], 404);
        }

        $currentQuantityKg = (float) ($request->current_quantity_kg ?? 0);
        $currentNumColli = (float) ($request->current_num_colli ?? 0);
        $availableQuantityKg = (float) ($product->residual_quantity_kg ?? $product->quantity_kg ?? 0);
        $availableNumColli = (float) ($product->num_colli ?? 0);

        if ($currentQuantityKg > $availableQuantityKg || $currentNumColli > $availableNumColli) {
            return response()->json([
                'message' => 'Unloading failed: You are trying to unload more than the remaining.',
                'errors' => [
                    'current_quantity_kg' => ["Maximum allowed: {$availableQuantityKg} kg"],
                    'current_num_colli' => ["Maximum allowed: {$availableNumColli} colli"],
                ]
            ], 422);
        }

        $unload = DB::transaction(function () use ($request, $product, $currentQuantityKg, $currentNumColli) {
            $unload = new UnloadOperation();
            $unload->pallet_id = $request->pallet_id;
            $unload->batch_id = $request->batch_id;
            $unload->ddt_of_exit = $request->ddt_of_exit;
            $unload->ddt_date = $request->ddt_date;
            $unload->owner_of_goods = $request->owner_of_goods;
            $unload->customer_recipient_of_goods = $request->customer_recipient_of_goods;
            $unload->current_quantity_kg = $currentQuantityKg;
            $unload->current_num_colli = $currentNumColli;
            $unload->unloaded_by = auth()->id();
            $unload->save();

            $this->syncResiduals($product);

            return $unload->fresh();
        });

        return response()->json([
            'message' => 'Unload successful',
            'remaining_quantity_kg' => $unload->remaning_quantity_kg,
            'remaining_num_colli' => $unload->remaning_num_colli,
            'unloaded_by' => $unload->unloader?->full_name ?? '-',
        ]);
    }

    public function show(UnloadOperation $UnloadOperation): UnloadOperation
    {
        return $UnloadOperation;
    }

    public function update(UnloadOperationRequest $request, UnloadOperation $unload)
    {
        $product = Product::where('pallet_id', $unload->pallet_id)->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found.'], 404);
        }

        $newQuantityKg = (float) ($request->current_quantity_kg ?? 0);
        $newNumColli = (float) ($request->current_num_colli ?? 0);
        $availableQuantityKg = (float) ($product->residual_quantity_kg ?? $product->quantity_kg ?? 0) + (float) $unload->current_quantity_kg;
        $availableNumColli = (float) ($product->num_colli ?? 0) + (float) $unload->current_num_colli;

        $errors = [];

        if ($newQuantityKg > $availableQuantityKg) {
            $errors['current_quantity_kg'] = ["Maximum allowed: {$availableQuantityKg} kg"];
        }

        if ($newNumColli > $availableNumColli) {
            $errors['current_num_colli'] = ["Maximum allowed: {$availableNumColli} colli"];
        }

        if (!empty($errors)) {
            return response()->json([
                'message' => 'Update failed: You are trying to unload more than the allowed quantity or colli.',
                'errors' => $errors
            ], 422);
        }

        $unload = DB::transaction(function () use ($request, $unload, $product, $newQuantityKg, $newNumColli) {
            $unload->current_quantity_kg = $newQuantityKg;
            $unload->current_num_colli = $newNumColli;
            $unload->owner_of_goods = $request->owner_of_goods;
            $unload->customer_recipient_of_goods = $request->customer_recipient_of_goods;
            $unload->batch_id = $request->batch_id;
            $unload->ddt_of_exit = $request->ddt_of_exit;
            $unload->ddt_date = $request->ddt_date;
            $unload->unloaded_by = auth()->id();
            $unload->save();

            $this->syncResiduals($product);

            return $unload->fresh();
        });

        return response()->json([
            'message' => 'Unload updated successfully',
            'remaining_quantity_kg' => $unload->remaning_quantity_kg,
            'remaining_num_colli' => $unload->remaning_num_colli,
            'unloaded_by' => $unload->unloader?->full_name ?? '-',
        ]);
    }

    public function destroy(UnloadOperation $UnloadOperation)
    {
        $product = Product::where('pallet_id', $UnloadOperation->pallet_id)->first();

        DB::transaction(function () use ($UnloadOperation, $product) {
            $UnloadOperation->delete();

            if ($product) {
                $this->syncResiduals($product);
            }
        });

        return deleted_responses('UnloadOperations');
    }

    public function movements()
    {
        $movements = UnloadOperation::select('pallet_id', 'current_quantity_kg', 'current_num_colli', 'ddt_date')
            ->where('current_quantity_kg', '>', 0)
            ->orWhere('current_num_colli', '>', 0)
            ->orderBy('ddt_date', 'desc')
            ->get();

        return response()->json($movements);
    }

    private function syncResiduals(Product $product): void
    {
        $totalQuantityKg = (float) ($product->quantity_kg ?? 0);
        $totalNumColli = (float) ($product->num_colli ?? 0);
        $remainingQuantityKg = $totalQuantityKg;
        $remainingNumColli = $totalNumColli;

        $unloads = UnloadOperation::where('pallet_id', $product->pallet_id)
            ->orderBy('id')
            ->get();

        foreach ($unloads as $unload) {
            $remainingQuantityKg = max($remainingQuantityKg - (float) ($unload->current_quantity_kg ?? 0), 0);
            $remainingNumColli = max($remainingNumColli - (float) ($unload->current_num_colli ?? 0), 0);

            $unload->totall_quantity_kg = $totalQuantityKg;
            $unload->totall_num_colli = $totalNumColli;
            $unload->remaning_quantity_kg = $remainingQuantityKg;
            $unload->remaning_num_colli = $remainingNumColli;
            $unload->saveQuietly();
        }

        $product->residual_quantity_kg = $remainingQuantityKg;
        $product->saveQuietly();
    }
}
