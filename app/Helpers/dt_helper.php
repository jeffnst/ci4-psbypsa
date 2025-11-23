<?php
declare(strict_types=1);

use CodeIgniter\I18n\Time;

/**
 * Helper Tanggal & Waktu (PHP 8.3, CI4.6)
 * Default TZ: Asia/Jakarta
 */

if (! function_exists('dt_time')) {
    /**
     * Parse berbagai tipe (string|int|Time|null) jadi objek Time
     */
    function dt_time(string|int|Time|null $val = null, string $tz = 'Asia/Jakarta'): ?Time
    {
        if ($val instanceof Time) return $val->setTimezone($tz);
        if ($val === null || $val === '') return null;
        if (is_int($val)) return Time::createFromTimestamp($val, $tz);
        // string
        return Time::parse($val, $tz);
    }
}

if (! function_exists('dt_sql')) {
    /**
     * Normalisasi ke format MySQL DATETIME 'Y-m-d H:i:s' (detik dipaksa 00 jika tidak ada)
     */
    function dt_sql(string|int|Time|null $val, string $tz = 'Asia/Jakarta'): ?string
    {
        $t = dt_time($val, $tz);
        if (! $t) return null;
        // paksa detik ke 0 (agar konsisten)
        $t = $t->setSecond(0);
        return $t->toDateTimeString(); // Y-m-d H:i:s
    }
}

if (! function_exists('dt_sql_date')) {
    /** Normalisasi ke format MySQL DATE 'Y-m-d' */
    function dt_sql_date(string|int|Time|null $val, string $tz = 'Asia/Jakarta'): ?string
    {
        $t = dt_time($val, $tz);
        return $t? $t->toDateString() : null; // Y-m-d
    }
}

if (! function_exists('dt_now')) {
    /** Waktu sekarang (SQL DATETIME) */
    function dt_now(string $tz = 'Asia/Jakarta'): string
    {
        return Time::now($tz)->setSecond(0)->toDateTimeString();
    }
}

if (! function_exists('dt_fmt')) {
    /**
     * Format human via pola PHP date() (default: d/m/Y H:i)
     * Contoh: dt_fmt('2025-09-27 08:10:00', 'd M Y H:i') => 27 Sep 2025 08:10
     */
    function dt_fmt(string|int|Time|null $val, string $pattern = 'd/m/Y H:i', string $tz = 'Asia/Jakarta'): ?string
    {
        $t = dt_time($val, $tz);
        return $t? $t->format($pattern) : null;
    }
}

if (! function_exists('dt_human')) {
    /**
     * Format human localized (Intl) – cocok untuk Bahasa Indonesia
     * pattern contoh: 'd MMM yyyy HH:mm'
     */
    function dt_human(string|int|Time|null $val, string $pattern = 'd MMM yyyy HH:mm', string $tz = 'Asia/Jakarta', string $locale = 'id_ID'): ?string
    {
        $t = dt_time($val, $tz);
        if (! $t) return null;

        $fmt = new IntlDateFormatter($locale, IntlDateFormatter::MEDIUM, IntlDateFormatter::SHORT, $tz, null, $pattern);
        return $fmt->format($t->getTimestamp());
    }
}

if (! function_exists('dt_age')) {
    /**
     * Hitung usia (tahun, bulan, hari) dari tanggal lahir sampai $to (default: sekarang)
     * return: ['years'=>int,'months'=>int,'days'=>int,'human'=>'x thn y bln z hr']
     */
    function dt_age(string|int|Time $birth, string|int|Time|null $to = null, string $tz = 'Asia/Jakarta'): array
    {
        $b = dt_time($birth, $tz);
        $e = dt_time($to, $tz) ?? Time::now($tz);
        $d = $b->difference($e); // CodeIgniter\I18n\TimeDifference

        return [
            'years' => $d->getYears(),
            'months'=> $d->getMonths(false) % 12,
            'days'  => $d->getDays(false) % 30,
            'human' => sprintf('%d thn %d bln %d hr', $d->getYears(), $d->getMonths(false)%12, $d->getDays(false)%30),
        ];
    }
}

if (! function_exists('dt_diff')) {
    /**
     * Durasi antara 2 waktu.
     * return: ['days'=>..,'hours'=>..,'minutes'=>..,'seconds'=>..,'human'=>'2h 15m']
     */
    function dt_diff(string|int|Time $start, string|int|Time $end, string $tz = 'Asia/Jakarta'): array
    {
        $s = dt_time($start, $tz);
        $e = dt_time($end, $tz);
        if (! $s || ! $e) return ['days'=>0,'hours'=>0,'minutes'=>0,'seconds'=>0,'human'=>'-'];

        $sec = max(0, $e->getTimestamp() - $s->getTimestamp());
        $days = intdiv($sec, 86400);  $sec %= 86400;
        $hrs  = intdiv($sec, 3600);   $sec %= 3600;
        $min  = intdiv($sec, 60);     $sec %= 60;

        $parts = [];
        if ($days) $parts[] = "{$days}d";
        if ($hrs)  $parts[] = "{$hrs}h";
        if ($min)  $parts[] = "{$min}m";
        if (!$days && !$hrs && !$min) $parts[] = $sec.'s';

        return ['days'=>$days,'hours'=>$hrs,'minutes'=>$min,'seconds'=>$sec,'human'=>implode(' ', $parts)];
    }
}

if (! function_exists('dt_between')) {
    /**
     * Cek apakah $check berada dalam rentang [$start, $end] (closed interval)
     */
    function dt_between(string|int|Time $start, string|int|Time $end, string|int|Time|null $check = null, string $tz = 'Asia/Jakarta', bool $closed = true): bool
    {
        $s = dt_time($start, $tz); $e = dt_time($end, $tz);
        $c = dt_time($check ?? Time::now($tz), $tz);
        if (! $s || ! $e || ! $c) return false;

        return $closed
            ? ($c->getTimestamp() >= $s->getTimestamp() && $c->getTimestamp() <= $e->getTimestamp())
            : ($c->getTimestamp() >  $s->getTimestamp() && $c->getTimestamp() <  $e->getTimestamp());
    }
}

if (! function_exists('dt_parse_range')) {
    /**
     * Parse string rentang "YYYY-MM-DD HH:mm - YYYY-MM-DD HH:mm"
     * return: ['start'=>Y-m-d H:i:s,'end'=>Y-m-d H:i:s] atau [null,null]
     */
    function dt_parse_range(string $range, string $tz = 'Asia/Jakarta'): array
    {
        $range = trim($range);
        if ($range === '' || ! str_contains($range, ' - ')) return [null, null];
        [$a, $b] = array_map('trim', explode(' - ', $range, 2));
        return [dt_sql($a, $tz), dt_sql($b, $tz)];
    }
}

if (! function_exists('dt_start_of_day')) {
    function dt_start_of_day(string|int|Time|null $val = null, string $tz = 'Asia/Jakarta'): ?string
    {
        $t = dt_time($val ?? Time::now($tz), $tz);
        return $t? $t->setTime(0,0,0)->toDateTimeString() : null;
    }
}

if (! function_exists('dt_end_of_day')) {
    function dt_end_of_day(string|int|Time|null $val = null, string $tz = 'Asia/Jakarta'): ?string
    {
        $t = dt_time($val ?? Time::now($tz), $tz);
        return $t? $t->setTime(23,59,59)->toDateTimeString() : null;
    }
}
