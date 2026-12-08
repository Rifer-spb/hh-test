<?php

namespace Shop\Cart;

readonly class CartItem
{
    public function __construct(
        public int $productId,
        public int $quantity
    ) {}
}
