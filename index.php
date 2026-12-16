<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Contracts/Diskon.php';
require_once __DIR__ . '/src/Discounts/DiskonPelajar.php';
require_once __DIR__ . '/src/Discounts/DiskonMember.php';
require_once __DIR__ . '/src/Discounts/TanpaDiskon.php';
require_once __DIR__ . '/src/Services/Kasir.php';

use App\Discounts\DiskonMember;
use App\Discounts\DiskonPelajar;
use App\Discounts\TanpaDiskon;
use App\Services\Kasir;

$kasir = new Kasir();
$totalBelanja = 100000.0;

echo 'Total awal: ' . $totalBelanja . PHP_EOL;
echo 'Bayar (Pelajar): ' . $kasir->bayar($totalBelanja, new DiskonPelajar()) . PHP_EOL;
echo 'Bayar (Member): ' . $kasir->bayar($totalBelanja, new DiskonMember()) . PHP_EOL;
echo 'Bayar (Tanpa Diskon): ' . $kasir->bayar($totalBelanja, new TanpaDiskon()) . PHP_EOL;
