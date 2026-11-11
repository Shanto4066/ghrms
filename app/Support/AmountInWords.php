<?php

namespace App\Support;

/**
 * Amount in words using Bangladeshi numbering (Crore / Lac / Thousand / Hundred).
 *
 *   AmountInWords::taka(1317625)    => "Taka Thirteen Lac Seventeen Thousand Six Hundred Twenty Five Only"
 *   AmountInWords::taka(1250.5)     => "Taka One Thousand Two Hundred Fifty and Fifty Paisa Only"
 */
class AmountInWords
{
    private const ONES = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
        'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen',
    ];

    private const TENS = [
        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
    ];

    public static function taka($amount): string
    {
        $amount = round((float) $amount, 2);
        $negative = $amount < 0;
        $amount = abs($amount);

        $taka = (int) floor($amount);
        $paisa = (int) round(($amount - $taka) * 100);
        if ($paisa === 100) {
            $taka++;
            $paisa = 0;
        }

        $text = 'Taka ' . ($taka === 0 && $paisa > 0 ? '' : self::integer($taka));
        $text = rtrim($text);
        if ($paisa > 0) {
            $text .= ($taka === 0 ? ' ' : ' and ') . self::integer($paisa) . ' Paisa';
        }

        return ($negative ? 'Minus ' : '') . $text . ' Only';
    }

    /**
     * Same as taka() without the leading "Taka":
     *   AmountInWords::words(5484)   => "Five Thousand Four Hundred Eighty Four Only"
     *   AmountInWords::words(0)      => "Zero Only"
     */
    public static function words($amount): string
    {
        $text = self::taka($amount);
        $negative = str_starts_with($text, 'Minus ');
        $text = preg_replace('/^(Minus )?Taka /', '', $text);

        return ($negative ? 'Minus ' : '') . $text;
    }

    /** Whole number to words (0 => "Zero"). */
    public static function integer(int $n): string
    {
        if ($n === 0) {
            return 'Zero';
        }

        $parts = [];
        foreach ([10000000 => 'Crore', 100000 => 'Lac', 1000 => 'Thousand', 100 => 'Hundred'] as $unit => $label) {
            if ($n >= $unit) {
                $parts[] = self::integer((int) floor($n / $unit)) . ' ' . $label;
                $n %= $unit;
            }
        }

        if ($n > 0) {
            $parts[] = $n < 20 ? self::ONES[$n] : trim(self::TENS[intdiv($n, 10)] . ' ' . self::ONES[$n % 10]);
        }

        return implode(' ', $parts);
    }
}
