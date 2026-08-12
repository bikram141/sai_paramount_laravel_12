<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Mail\ProductCreatedMail;
use App\Models\Product;
use App\Services\ProductCacheService;
use App\Services\ProductFinder;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProductController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProductCacheService $cacheService,
        protected ProductFinder $productFinder
    ) {
    }

    public function index(ProductIndexRequest $request)
    {
        $page = (int) $request->input('page', 1);
        $search = $request->input('search');
        $status = $request->input('status');
        $perPage = (int) $request->input('per_page', config('products.default_per_page', 15));

        $cacheKey = $this->cacheService->listCacheKey($page, $search, $status, $perPage);

        $products = $this->cacheService->remember($cacheKey, function () use ($search, $status, $perPage) {
            return Product::with('categories')
                ->search($search)
                ->status($status)
                ->latest()
                ->paginate($perPage);
        });

        return $this->success([
            'items' => ProductResource::collection($products),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ],
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());
        $this->cacheService->flush();

        Mail::to(config('products.notification_email'))
            ->send(new ProductCreatedMail($product));

        return $this->success(
            new ProductResource($product),
            'Product created successfully',
            201
        );
    }

    public function show($id)
    {
        $product = $this->productFinder->findOrFail((int) $id, ['categories']);

        return $this->success(new ProductResource($product));
    }

    public function update(UpdateProductRequest $request, $id)
    {
        $product = $this->productFinder->findOrFail((int) $id);
        $product->update($request->validated());
        $this->cacheService->flush();

        return $this->success(
            new ProductResource($product->fresh()->load('categories')),
            'Product updated successfully'
        );
    }

    public function destroy($id)
    {
        $product = $this->productFinder->findOrFail((int) $id);

        Log::info('Product deleted', [
            'product_id' => $product->id,
            'timestamp' => now()->toDateTimeString(),
        ]);

        $product->delete();
        $this->cacheService->flush();

        return $this->success(null, 'Product deleted successfully');
    }
}
