<?php

declare(strict_types=1);

namespace App\Domain\Product\ValueObjects;

use InvalidArgumentException;

final readonly class ProductName
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        $length = mb_strlen($value);

        if ($length < 3 || $length > 100) {
            throw new InvalidArgumentException('Product name must contain between 3 and 100 characters.');
        }

        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }
}
