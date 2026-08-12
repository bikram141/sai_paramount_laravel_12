<?php

namespace App\Services;

use App\Exceptions\ProductNotFoundException;
use App\Models\Product;

class ProductFinder
{
    public function findOrFail(int $id, array $with = []): Product
    {
        $query = Product::query();

        if (! empty($with)) {
            $query->with($with);
        }

        $product = $query->find($id);

        if (! $product) {
            throw new ProductNotFoundException($id);
        }

        return $product;
    }
}
