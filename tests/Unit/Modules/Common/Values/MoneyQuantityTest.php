<?php

use App\Modules\Common\Values\Money;
use App\Modules\Common\Values\Quantity;

it('normalizes money values to the shared scale', function () {
    expect((string) Money::of('12.345'))->toBe('12.35')
        ->and((string) Money::of(9))->toBe('9.00');
});

it('normalizes quantity values to the shared scale', function () {
    expect((string) Quantity::of('1.23456'))->toBe('1.235')
        ->and((string) Quantity::of('5'))->toBe('5.000');
});

it('rejects invalid decimal strings', function () {
    Money::of('abc');
})->throws(InvalidArgumentException::class);
