<?php

declare(strict_types=1);

namespace App\Application\Product\Handlers;

use App\Application\Product\Commands\CreateProductCommand;
use App\Application\Product\DTOs\ProductData;
use App\Domain\Product\Entities\Product;
use App\Domain\Product\Exceptions\DuplicateProductName;
use App\Domain\Product\Repositories\ProductRepository;
use App\Domain\Product\ValueObjects\Money;
use App\Domain\Product\ValueObjects\ProductId;
use App\Domain\Product\ValueObjects\ProductName;

final readonly class CreateProductHandler
{
    public function __construct(private ProductRepository $products) {}

    public function handle(CreateProductCommand $command): ProductData
    {
        $name = new ProductName($command->name);

        if ($this->products->existsByName($name)) {
            throw DuplicateProductName::for($name->value());
        }

        $product = Product::create(
            id: ProductId::new(),
            name: $name,
            price: new Money($command->priceAmount, $command->currency),
        );

        $this->products->save($product);

        return ProductData::fromEntity($product);
    }
}
