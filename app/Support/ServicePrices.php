<?php

namespace App\Support;

/**
 * Satu sumber harga. View & server pakai daftar ini supaya harga tidak bisa
 * dimanipulasi dari hidden input.
 */
class ServicePrices
{
    public const PRINT = [
        'bw'    => 500,
        'color' => 1500,
        'photo' => 2500,
    ];

    public const SERVICE = [
        'Service LCD'         => 350000,
        'Service Baterai'     => 120000,
        'Service Keyboard'    => 150000,
        'Service Hardisk'     => 200000,
        'Service RAM'         => 100000,
        'Service Charger'     => 80000,
        'Service Motherboard' => 300000,
        'Service Overheating' => 75000,
        'Service Umum'        => 50000,
        'Install Windows'     => 100000,
    ];

    public static function print(string $type, int $qty): int
    {
        return (self::PRINT[$type] ?? 500) * max(1, min(9999, $qty));
    }

    public static function service(string $service): int
    {
        return self::SERVICE[$service] ?? 0;
    }
}
