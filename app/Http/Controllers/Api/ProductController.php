<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\ProductIndexRequest;
use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\Products\UpdateProductRequest;
use App\Http\Resources\Products\ProductResource;
use App\Http\Resources\Products\ProductCollection;
use App\Models\Product;
use App\Services\ProductService;
use App\DTO\Products\ProductIndexRequestDTO;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request, ProductService $service): JsonResponse
    {
        return response()->json($service->getIndexData(ProductIndexRequestDTO::fromRequest($request)));
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::query()->create($request->validated());

        return response()->json(['data' => new ProductResource($product->load('category'))], 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json(['data' => new ProductResource($product->load('category'))]);
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return response()->json(['data' => new ProductResource($product->load('category'))]);
    }

    public function delete(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([], 204);
    }
}
