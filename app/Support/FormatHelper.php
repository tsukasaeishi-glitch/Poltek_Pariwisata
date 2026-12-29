<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class FormatHelper
{
    private const MONTHS_ID = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public static function rupiah(float|int|string|null $amount): string
    {
        $numeric = (float) ($amount ?? 0);

        return 'Rp '.number_format($numeric, 0, ',', '.');
    }

    public static function tanggal(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        $dt = $date instanceof CarbonInterface ? $date : Carbon::parse($date);
        $month = self::MONTHS_ID[(int) $dt->format('n')] ?? $dt->format('F');

        return $dt->format('j').' '.$month.' '.$dt->format('Y');
    }
}
