<?php

if (! function_exists('round_money')) {
    /**
     * Round a monetary / pricing value to exactly 2 decimal places using the
     * 3-decimal-place intermediate strategy:
     *
     *   1. Round to 3 dp first  (e.g. 12.3456  → 12.346)
     *   2. Round to 2 dp second (e.g. 12.346   → 12.35)
     *
     * This guarantees that a value whose 3rd decimal digit is ≥ 5 is always
     * rounded UP in the final 2-dp result (standard half-up / banker-safe).
     * The returned float is always stored / returned with exactly 2 dp of
     * precision and should be used for ALL pricing fields (delivery fee,
     * service fee, distance cost, duration cost, totals, etc.).
     *
     * @param  float|int|string  $value
     * @return float
     */
    function round_money(float|int|string $value): float
    {
        return round(round((float) $value, 3), 2);
    }
}

