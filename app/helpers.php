<?php

if (! function_exists('rupiah')) {
    /** Format angka menjadi rupiah: Rp 150.000 */
    function rupiah(int|float|string|null $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}

if (! function_exists('tanggal_indo')) {
    /** Format tanggal ke Bahasa Indonesia: 28 Desember 2026 */
    function tanggal_indo(DateTimeInterface|string|null $date): string
    {
        if ($date === null || $date === '') {
            return '-';
        }

        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $timestamp = $date instanceof DateTimeInterface ? $date->getTimestamp() : strtotime((string) $date);

        if ($timestamp === false) {
            return '-';
        }

        return date('j', $timestamp).' '.$months[(int) date('n', $timestamp)].' '.date('Y', $timestamp);
    }
}

if (! function_exists('jam_indo')) {
    /** Format jam: 08.30 WIB */
    function jam_indo(?string $time): string
    {
        if ($time === null || $time === '') {
            return '-';
        }

        return str_replace(':', '.', substr($time, 0, 5)).' WIB';
    }
}
