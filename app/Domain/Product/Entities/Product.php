<?php

declare(strict_types=1);

namespace App\Domain\Product\Entities;

use App\Domain\Product\ValueObjects\Money;
use App\Domain\Product\ValueObjects\ProductId;
use App\Domain\Product\ValueObjects\ProductName;

final readonly class Product
{
    private function __construct(
        private ProductId $id,
        private ProductName $name,
        private Money $price,
    ) {}

    public static function create(ProductId $id, ProductName $name, Money $price): self
    {
        return new self($id, $name, $price);
    }

    public static function reconstitute(ProductId $id, ProductName $name, Money $price): self
    {
        return new self($id, $name, $price);
    }

    public function id(): ProductId
    {
        return $this->id;
    }

    public function name(): ProductName
    {
        return $this->name;
    }

    public function price(): Money
    {
        return $this->price;
    }
}
