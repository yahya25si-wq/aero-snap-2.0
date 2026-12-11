<?php

/*
| Pembayaran Aero.Snap.
| driver "demo" = simulasi untuk presentasi (tidak ada uang sungguhan).
| Untuk produksi, buat class yang mengimplementasikan App\Payments\PaymentGateway
| (mis. MidtransGateway), daftarkan di `gateways`, lalu ganti PAYMENT_DRIVER di .env.
*/
return [
    'driver' => env('PAYMENT_DRIVER', 'demo'),
    'gateways' => ['demo' => App\Payments\DemoGateway::class],

    'expire_minutes' => (int) env('PAYMENT_EXPIRE_MINUTES', 60),

    'demo' => [
        'merchant' => 'AERO.SNAP DEMO',
        'account_name' => 'AERO.SNAP DEMO',
        'account_number' => '000000000000000',
        'banks' => [
            'bca' => 'BCA', 'bri' => 'BRI', 'bni' => 'BNI', 'mandiri' => 'Mandiri', 'lainnya' => 'Bank Lainnya',
        ],
    ],
];
