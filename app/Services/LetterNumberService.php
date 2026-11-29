<?php

namespace App\Services;

use App\Models\LetterRequest;
use App\Models\LetterType;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

class LetterNumberService
{
    /**
     * Map of numeric month (1-12) to Roman numeral.
     */
    protected const ROMAN_MONTHS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    /**
     * Generate the next unique official letter number.
     * Format: NNN/KODE/BULAN_ROMAWI/TAHUN (e.g., 001/SKU/XI/2026).
     */
    public function generate(LetterType|string $letterType, ?DateTimeInterface $date = null): string
    {
        $code = $letterType instanceof LetterType ? $letterType->code : $letterType;
        $date = $date ? Carbon::parse($date)->setTimezone('Asia/Jakarta') : Carbon::now('Asia/Jakarta');
        $year = (int) $date->format('Y');
        $month = (int) $date->format('n');

        return DB::transaction(function () use ($code, $year, $month) {
            $existingNumbers = LetterRequest::whereNotNull('letter_number')
                ->where(function ($q) use ($year) {
                    $q->whereYear('letter_date', $year)
                      ->orWhere('letter_number', 'like', "%/{$year}");
                })
                ->lockForUpdate()
                ->pluck('letter_number');

            $maxSeq = 0;
            foreach ($existingNumbers as $num) {
                if (preg_match('/^(\d+)\//', $num, $matches)) {
                    $seq = (int) $matches[1];
                    if ($seq > $maxSeq) {
                        $maxSeq = $seq;
                    }
                }
            }

            $nextSeq = $maxSeq + 1;
            $formattedSeq = sprintf('%03d', $nextSeq);
            $romanMonth = $this->toRomanMonth($month);
            $codeUpper = strtoupper(trim($code));

            return "{$formattedSeq}/{$codeUpper}/{$romanMonth}/{$year}";
        });
    }

    /**
     * Convert month number (1-12) to Roman numerals.
     */
    public function toRomanMonth(int $month): string
    {
        return self::ROMAN_MONTHS[$month] ?? 'I';
    }
}
