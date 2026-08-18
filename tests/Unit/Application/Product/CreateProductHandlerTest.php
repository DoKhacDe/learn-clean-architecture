<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Product;

use App\Application\Product\Commands\CreateProductCommand;
use App\Application\Product\Handlers\CreateProductHandler;
use App\Domain\Product\Entities\Product;
use App\Domain\Product\Exceptions\DuplicateProductName;
use App\Domain\Product\Repositories\ProductRepository;
use App\Domain\Product\ValueObjects\ProductName;
use PHPUnit\Framework\TestCase;

final class CreateProductHandlerTest extends TestCase
{
    public function test_it_creates_and_saves_a_product(): void
    {
        $repository = new InMemoryProductRepository;
        $handler = new CreateProductHandler($repository);

        $result = $handler->handle(new CreateProductCommand(
            name: 'Clean Architecture Book',
            priceAmount: 250000,
            currency: 'VND',
        ));

        self::assertSame('Clean Architecture Book', $result->name);
        self::assertSame(250000, $result->priceAmount);
        self::assertCount(1, $repository->products);
    }

    public function test_it_rejects_a_duplicate_product_name(): void
    {
        $repository = new InMemoryProductRepository;
        $handler = new CreateProductHandler($repository);
        $command = new CreateProductCommand('Clean Architecture Book', 250000, 'VND');
        $handler->handle($command);

        $this->expectException(DuplicateProductName::class);

        $handler->handle($command);
    }
}

final class InMemoryProductRepository implements ProductRepository
{
    /** @var array<string, Product> */
    public array $products = [];

    public function save(Product $product): void
    {
        $this->products[$product->id()->value()] = $product;
    }

    public function existsByName(ProductName $name): bool
    {
        foreach ($this->products as $product) {
            if ($product->name()->value() === $name->value()) {
                return true;
            }
        }

        return false;
    }
}
