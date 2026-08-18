<?php

declare(strict_types=1);

namespace App\Domain\Product\Exceptions;

use DomainException;

final class DuplicateProductName extends DomainException
{
    public static function for(string $name): self
    {
        return new self(sprintf('A product named "%s" already exists.', $name));
    }
}
