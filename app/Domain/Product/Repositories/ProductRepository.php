<?php

declare(strict_types=1);

namespace App\Domain\Product\Repositories;

use App\Domain\Product\Entities\Product;
use App\Domain\Product\ValueObjects\ProductName;

interface ProductRepository
{
    public function save(Product $product): void;

    public function existsByName(ProductName $name): bool;
}
