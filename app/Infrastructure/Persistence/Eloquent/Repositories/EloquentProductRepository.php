<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Product\Entities\Product;
use App\Domain\Product\Repositories\ProductRepository;
use App\Domain\Product\ValueObjects\ProductName;
use App\Infrastructure\Persistence\Eloquent\Models\ProductModel;

final class EloquentProductRepository implements ProductRepository
{
    public function save(Product $product): void
    {
        ProductModel::query()->updateOrCreate(
            ['id' => $product->id()->value()],
            [
                'name' => $product->name()->value(),
                'price_amount' => $product->price()->amount(),
                'currency' => $product->price()->currency(),
            ],
        );
    }

    public function existsByName(ProductName $name): bool
    {
        return ProductModel::query()
            ->where('name', $name->value())
            ->exists();
    }
}
