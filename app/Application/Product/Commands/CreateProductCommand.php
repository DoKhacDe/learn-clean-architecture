<?php

declare(strict_types=1);

namespace App\Application\Product\Commands;

final readonly class CreateProductCommand
{
    public function __construct(
        public string $name,
        public int $priceAmount,
        public string $currency,
    ) {}
}
