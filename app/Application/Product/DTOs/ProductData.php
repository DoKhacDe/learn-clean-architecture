<?php

declare(strict_types=1);

namespace App\Application\Product\DTOs;

use App\Domain\Product\Entities\Product;

final readonly class ProductData
{
    public function __construct(
        public string $id,
        public string $name,
        public int $priceAmount,
        public string $currency,
    ) {}

    public static function fromEntity(Product $product): self
    {
        return new self(
            id: $product->id()->value(),
            name: $product->name()->value(),
            priceAmount: $product->price()->amount(),
            currency: $product->price()->currency(),
        );
    }
}
