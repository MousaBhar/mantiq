<?php

if (! function_exists('localized')) {
    /**
     * Pick the Arabic or the default value according to the active UI language.
     */
    function localized(?string $default, ?string $arabic): ?string
    {
        if (app()->getLocale() === 'ar' && filled($arabic)) {
            return $arabic;
        }

        return $default ?? $arabic;
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        $amount = (float) $amount;
        $symbol = config('payments.symbol', '₪');

        if ($amount <= 0) {
            return __('Free');
        }

        $formatted = rtrim(rtrim(number_format($amount, 2, '.', ','), '0'), '.');

        return app()->getLocale() === 'ar'
            ? $formatted . ' ' . $symbol
            : $symbol . $formatted;
    }
}

if (! function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return app()->getLocale() === 'ar';
    }
}
