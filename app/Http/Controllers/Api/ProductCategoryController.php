<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignCategoriesRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductCacheService;
use App\Services\ProductFinder;
use App\Traits\ApiResponse;

class ProductCategoryController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProductCacheService $cacheService,
        protected ProductFinder $productFinder
    ) {
    }

    public function assign(AssignCategoriesRequest $request, $id)
    {
        $product = $this->productFinder->findOrFail((int) $id);
        $product->categories()->sync($request->category_ids);
        $this->cacheService->flush();

        return $this->success(
            new ProductResource($product->load('categories')),
            'Categories assigned successfully'
        );
    }
}
