<?php

namespace App\GraphQL\Mutations;

use App\Models\Product;

class DecrementStockMutation
{
    public function __invoke($_, array $args): array
    {
        $product = Product::find($args['product_id']);

        if (!$product) {
            return [
                'product_id'    => $args['product_id'],
                'product_name'  => '',
                'current_stock' => 0,
                'success'       => false,
                'message'       => 'Produk tidak ditemukan',
            ];
        }

        if ($product->stock < $args['quantity']) {
            return [
                'product_id'    => $product->id,
                'product_name'  => $product->name,
                'current_stock' => $product->stock,
                'success'       => false,
                'message'       => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock,
            ];
        }

        $product->decrement('stock', $args['quantity']);
        $product->refresh();

        return [
            'product_id'    => $product->id,
            'product_name'  => $product->name,
            'current_stock' => $product->stock,
            'success'       => true,
            'message'       => 'Stok berhasil dikurangi. Sisa stok: ' . $product->stock,
        ];
    }
}
