<?php

declare(strict_types=1);

namespace Cel\Value;

use Cel\Exception\UnsupportedOperationException;
use Override;

use function strcmp;

/**
 * Represents a string value.
 *
 * @api
 */
final readonly class StringValue extends Value
{
    public function __construct(
        public string $value,
    ) {}

    #[Override]
    public function getKind(): ValueKind
    {
        return ValueKind::String;
    }

    #[Override]
    public function isZeroValue(): bool
    {
        return '' === $this->value;
    }

    #[Override]
    public function isEqual(Value $other): bool
    {
        return $other instanceof StringValue && $this->value === $other->value;
    }

    #[Override]
    public function isGreaterThan(Value $other): bool
    {
        if (!$other instanceof StringValue) {
            throw UnsupportedOperationException::forComparison($this, $other);
        }

        return strcmp($this->value, $other->value) > 0;
    }

    #[Override]
    public function isLessThan(Value $other): bool
    {
        if (!$other instanceof StringValue) {
            throw UnsupportedOperationException::forComparison($this, $other);
        }

        return strcmp($this->value, $other->value) < 0;
    }

    #[Override]
    public function getRawValue(): string
    {
        return $this->value;
    }
}
