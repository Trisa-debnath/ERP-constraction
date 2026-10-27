<?php

namespace App\Modules\Common\Values\Concerns;

trait NormalizesDecimal
{
    protected static function normalizeDecimal(string|int|float $value, int $scale): string
    {
        $normalized = is_string($value) ? trim($value) : (string) $value;

        if ($normalized === '') {
            throw new \InvalidArgumentException('Decimal value cannot be empty.');
        }

        if (is_float($value)) {
            $normalized = sprintf('%.14F', $value);
        }

        if (! preg_match('/^-?\d+(?:\.\d+)?$/', $normalized)) {
            throw new \InvalidArgumentException("Invalid decimal value [{$normalized}].");
        }

        $negative = str_starts_with($normalized, '-');
        $unsigned = ltrim($normalized, '-');
        [$whole, $fraction] = array_pad(explode('.', $unsigned, 2), 2, '');

        $whole = ltrim($whole, '0');
        $whole = $whole === '' ? '0' : $whole;
        $fraction = preg_replace('/\D/', '', $fraction) ?? '';
        $roundedFraction = substr(str_pad($fraction, $scale + 1, '0'), 0, $scale + 1);
        $carry = $scale >= 0 && ((int) ($roundedFraction[$scale] ?? '0')) >= 5;
        $fraction = substr($roundedFraction, 0, $scale);

        if ($scale > 0) {
            $fraction = str_pad($fraction, $scale, '0');
        }

        if ($carry) {
            [$whole, $fraction] = self::incrementDecimal($whole, $fraction, $scale);
        }

        $result = $scale > 0 ? "{$whole}.{$fraction}" : $whole;

        if ($negative && $result !== '0' && $result !== '0.'.str_repeat('0', $scale)) {
            return "-{$result}";
        }

        return $result;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private static function incrementDecimal(string $whole, string $fraction, int $scale): array
    {
        if ($scale === 0) {
            return [self::incrementWhole($whole), ''];
        }

        $digits = str_split(str_pad($fraction, $scale, '0'));

        for ($index = $scale - 1; $index >= 0; $index--) {
            if ($digits[$index] !== '9') {
                $digits[$index] = (string) (((int) $digits[$index]) + 1);

                return [$whole, implode('', $digits)];
            }

            $digits[$index] = '0';
        }

        return [self::incrementWhole($whole), implode('', $digits)];
    }

    private static function incrementWhole(string $whole): string
    {
        $digits = str_split($whole);

        for ($index = count($digits) - 1; $index >= 0; $index--) {
            if ($digits[$index] !== '9') {
                $digits[$index] = (string) (((int) $digits[$index]) + 1);

                return implode('', $digits);
            }

            $digits[$index] = '0';
        }

        array_unshift($digits, '1');

        return implode('', $digits);
    }
}
