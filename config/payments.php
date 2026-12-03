<?php

/*
|--------------------------------------------------------------------------
| Payments (Mantiq)
|--------------------------------------------------------------------------
| Palestine-friendly checkout. Out of the box the platform supports MANUAL
| payment: the student pays by bank transfer or an e-wallet (Jawwal Pay,
| PalPay, Reflect, ...), enters the transaction number / uploads the receipt,
| and an administrator approves the order, which instantly unlocks the course.
|
| Each method below is shown at checkout only when its "account" value is
| filled in your .env file. Online card gateways can be plugged in through
| App\Services\Payments\Contracts\PaymentGateway (see README).
*/

return [

    'driver' => env('PAYMENT_DRIVER', 'manual'),

    'currency' => env('PAYMENT_CURRENCY', 'ILS'),
    'symbol' => env('PAYMENT_CURRENCY_SYMBOL', '₪'),

    'methods' => [

        'bank_transfer' => [
            'label' => 'Bank transfer',
            'label_ar' => 'حوالة بنكية',
            'provider' => env('PAY_BANK_NAME', ''),          // e.g. Bank of Palestine
            'account' => env('PAY_BANK_ACCOUNT', ''),        // account number / IBAN
            'holder' => env('PAY_BANK_HOLDER', ''),
        ],

        'jawwal_pay' => [
            'label' => 'Jawwal Pay',
            'label_ar' => 'جوال باي',
            'provider' => 'Jawwal Pay',
            'account' => env('PAY_JAWWAL_PAY_NUMBER', ''),
            'holder' => env('PAY_JAWWAL_PAY_HOLDER', ''),
        ],

        'palpay' => [
            'label' => 'PalPay',
            'label_ar' => 'بال باي',
            'provider' => 'PalPay',
            'account' => env('PAY_PALPAY_NUMBER', ''),
            'holder' => env('PAY_PALPAY_HOLDER', ''),
        ],

        'reflect' => [
            'label' => 'Reflect wallet',
            'label_ar' => 'محفظة ريفلكت',
            'provider' => 'Reflect',
            'account' => env('PAY_REFLECT_NUMBER', ''),
            'holder' => env('PAY_REFLECT_HOLDER', ''),
        ],

        'cash' => [
            'label' => 'Cash at our office',
            'label_ar' => 'دفع نقدي في المقر',
            'provider' => '',
            'account' => env('PAY_CASH_NOTE', ''),
            'holder' => '',
        ],
    ],

    'support_whatsapp' => env('SUPPORT_WHATSAPP', ''),
];
