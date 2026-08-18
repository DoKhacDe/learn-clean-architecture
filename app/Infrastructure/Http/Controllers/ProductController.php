<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Controllers;

use App\Application\Product\Commands\CreateProductCommand;
use App\Application\Product\Handlers\CreateProductHandler;
use App\Infrastructure\Http\Requests\CreateProductRequest;
use Illuminate\Http\JsonResponse;

final readonly class ProductController
{
    public function store(
        CreateProductRequest $request,
        CreateProductHandler $handler,
    ): JsonResponse {
        $command = new CreateProductCommand(
            name: $request->string('name')->toString(),
            priceAmount: $request->integer('price_amount'),
            currency: $request->string('currency', 'VND')->toString(),
        );

        $product = $handler->handle($command);

        return response()->json([
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'price_amount' => $product->priceAmount,
                'currency' => $product->currency,
            ],
        ], 201);
    }
}
