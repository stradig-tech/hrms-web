<?php

namespace App\Support;

class CsvExporter
{
    /**
     * Neutralize spreadsheet formula injection (CWE-1236) before passing values to fputcsv().
     */
    public static function sanitizeCell(mixed $value): string
    {
        $string = (string) ($value ?? '');

        if ($string !== '' && in_array($string[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $string;
        }

        return $string;
    }

    /**
     * @param  resource  $handle
     * @param  array<int, mixed>  $row
     */
    public static function writeRow($handle, array $row): void
    {
        fputcsv($handle, array_map([self::class, 'sanitizeCell'], $row));
    }
}
