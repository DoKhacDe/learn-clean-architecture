<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Product;

use App\Domain\Product\ValueObjects\ProductName;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ProductNameTest extends TestCase
{
    public function test_it_trims_and_accepts_a_valid_name(): void
    {
        $name = new ProductName('  Clean Architecture Book  ');

        self::assertSame('Clean Architecture Book', $name->value());
    }

    public function test_it_rejects_a_name_shorter_than_three_characters(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new ProductName('ab');
    }
}
