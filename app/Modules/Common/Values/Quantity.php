<?php

namespace App\Modules\Common\Values;

use App\Modules\Common\Values\Concerns\NormalizesDecimal;

final class Quantity
{
    use NormalizesDecimal;

    public const SCALE = 3;

    public function __construct(public readonly string $value) {}

    public static function of(string|int|float $value): self
    {
        return new self(self::normalizeDecimal($value, self::SCALE));
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
