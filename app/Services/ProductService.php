<?php

namespace App\Services;

use App\DTO\Products\ProductIndexRequestDTO;
use App\Http\Resources\Products\ProductCollection;
use App\Models\Product;

class ProductService
{
    public function getIndexData(ProductIndexRequestDTO $request): array
    {
        $filters = [
            'category_id' => $request->category_id ?? null,
            'in_stock' => $request->in_stock ?? null,
        ];
        $sort = 'id';

        $query = Product::query()
            ->with('category')
            ->applyFilters($filters)
            ->applySort($sort);

        $paginator = $query->paginate($request->per_page ?? 10);

        $aggregate = Product::query()
            ->applyFilters($filters)
            ->where('in_stock', true)
            ->selectRaw('COUNT(*) as count, COALESCE(SUM(price), 0) as total_price')
            ->first();

        $collection = (new ProductCollection($paginator))
            ->withAggregates([
                'in_stock_count' => (int) ($aggregate->count ?? 0),
                'in_stock_total_price' => number_format((float) ($aggregate->total_price ?? 0), 2, '.', ''),
            ]);

        return $collection->toArray(request());
    }
}
