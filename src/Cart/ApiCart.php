<?php

namespace App\Cart;

use App\Entity\Product;

class ApiCart implements CartInterface
{
    public function add(Product $product, int $quantity = 1): void
    {
        dd('ApiCart::add', $product, $quantity);
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove', $productId);
    }

    public function getItems(): array
    {
        dd('ApiCart::getItems');
    }

    public function clear(): void
    {
        dd('ApiCart::clear');
    }

    public function getTotal(): float
    {
        dd('ApiCart::getTotal');
    }
}