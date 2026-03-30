<?php

namespace App\Http\Controllers\Invoice\Product;

use App\Filters\Invoice\Product\ProductFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\Product\ProductRequest;
use App\Models\Invoice\Product\Product;
use App\Models\Invoice\UnloadOperation\UnloadOperation;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function __construct(ProductFilter $filter)
    {
        $this->filter = $filter;
    }

    public function index()
    {
        return Product::query()
            ->filter($this->filter)
            ->with('category:id,name', 'unit:id,name')
            ->orderBy('id', request()->get('orderBy', 'desc'))
            ->paginate(request('per_page', 10));
    }



    public function store(ProductRequest $request)
    {
        Product::create($this->prepareProductPayload($request));
        return created_responses('products');
    }


    public function show(Product $product): Product
    {
        return $product;
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($this->prepareProductPayload($request, $product));

        return updated_responses('products');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return deleted_responses('products');
    }



    

    public function selectedPallets()
{
    $search = request()->input('search');
    $perPage = request()->get('per_page', 50);

    $query = Product::whereNotNull('pallet_id')
        ->select('pallet_id')
        ->distinct();

    if (!empty($search)) {
        $query->where('pallet_id', 'like', "%{$search}%");
    }

    $pallets = $query->orderBy('pallet_id', 'desc')
        ->paginate($perPage)
        ->getCollection()
        ->map(function ($item) {
            return [
                'id' => $item->pallet_id, 
                'label' => 'Pallet #' . $item->pallet_id
            ];
        })
        ->values();

    return response()->json([
        'data' => $pallets,
        'current_page' => request()->get('page', 1),
        'per_page' => $perPage,
        'total' => $query->count()
    ]);
}


    public function getPalletIds()
    {
        $palletIds = Product::select('pallet_id')
            ->distinct()
            ->pluck('pallet_id');

        return response()->json($palletIds);
    }

    private function prepareProductPayload(ProductRequest $request, ?Product $product = null): array
    {
        $payload = $request->all();

        $quantityKg = array_key_exists('quantity_kg', $payload) && $payload['quantity_kg'] !== null && $payload['quantity_kg'] !== ''
            ? (float) $payload['quantity_kg']
            : (float) ($product?->quantity_kg ?? 0);

        if (array_key_exists('residual_quantity_kg', $payload) && $payload['residual_quantity_kg'] !== null && $payload['residual_quantity_kg'] !== '') {
            $payload['residual_quantity_kg'] = min((float) $payload['residual_quantity_kg'], $quantityKg);

            return $payload;
        }

        if ($product) {
            $alreadyUnloaded = max(((float) $product->quantity_kg) - ((float) ($product->residual_quantity_kg ?? $product->quantity_kg)), 0);
            $payload['residual_quantity_kg'] = max($quantityKg - $alreadyUnloaded, 0);

            return $payload;
        }

        $payload['residual_quantity_kg'] = $quantityKg;

        return $payload;
    }
}
