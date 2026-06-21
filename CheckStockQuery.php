<?php

namespace App\GraphQL\Queries;

use App\Models\Product;

class CheckStockQuery
{
    public function __invoke($_, array $args): array
    {
        $product = Product::find($args['product_id']);

        if (!$product) {
            return [
                'product_id'   => $args['product_id'],
                'product_name' => '',
                'current_stock'=> 0,
                'success'      => false,
                'message'      => 'Produk tidak ditemukan',
            ];
        }

        return [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'current_stock'=> $product->stock,
            'success'      => true,
            'message'      => 'Stok tersedia: ' . $product->stock,
        ];
    }
}
