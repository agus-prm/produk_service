<?php

namespace App\GraphQL\Mutations;

use App\Models\Product;

class DeleteProductMutation
{
    public function __invoke($_, array $args): ?Product
    {
        $product = Product::find($args['id']);

        if (!$product) {
            throw new \Exception('Produk tidak ditemukan');
        }

        $product->delete(); // soft delete

        return $product;
    }
}
