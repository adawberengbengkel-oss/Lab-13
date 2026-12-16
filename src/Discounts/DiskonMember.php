<?php

declare(strict_types=1);

namespace App\Discounts;

use App\Contracts\Diskon;

class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0.0, $total - 5000.0); // Potongan 5.000 (100.000 -> 95.000)
    }
}
